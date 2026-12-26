<?php
namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\DocumentChunk;
use App\Models\QuestionHistory;
use App\Services\EmbeddingService;
use App\Services\GroqService;
use Illuminate\Http\Request;
use Smalot\PdfParser\Parser;

class DocumentController extends Controller
{
    protected EmbeddingService $embeddingService;

    protected GroqService $groqService;

    public function __construct(
        EmbeddingService $embeddingService,
        GroqService $groqService
    ) {
        $this->embeddingService = $embeddingService;
        $this->groqService = $groqService;
    }

    /*
    |--------------------------------------------------------------------------
    | HOME PAGE
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $document = Document::first();

        $histories = QuestionHistory::latest()->get();

        return view('document', [
            'document' => $document,
            'question' => null,
            'answer' => null,
            'histories' => $histories,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | UPLOAD DOCUMENT
    |--------------------------------------------------------------------------
    */

    public function upload(Request $request)
    {
        // Only one document allowed

        if (Document::count() >= 1) {

            return redirect('/')
                ->withErrors([
                    'document' =>
                        'Only one document can be uploaded.'
                ]);
        }

        // Validate file

        $request->validate([
            'document' =>
                'required|mimes:pdf,txt|max:10240',
        ]);

        // Store document

        $path = $request
            ->file('document')
            ->store('documents');

        $document = Document::create([
            'name' =>
                $request->file('document')->getClientOriginalName(),

            'file_path' =>
                $path,
        ]);

        /*
        |--------------------------------------------------------------------------
        | PDF
        |--------------------------------------------------------------------------
        */

        if (
            $request
                ->file('document')
                ->getClientOriginalExtension()
                === 'pdf'
        ) {

            $parser = new Parser();

            $pdf = $parser->parseFile(
                $request->file('document')->getRealPath()
            );

            $pages = $pdf->getPages();

            foreach ($pages as $pageIndex => $page) {

                $pageText = trim(
                    $page->getText()
                );

                // Skip empty pages

                if (empty($pageText)) {

                    continue;
                }

                $pageNumber = $pageIndex + 1;

                /*
                |--------------------------------------------------------------------------
                | Smart Chunking
                |--------------------------------------------------------------------------
                */

                $words = preg_split(
                    '/\s+/',
                    $pageText
                );

                $chunks = [];

                $currentChunk = '';

                foreach ($words as $word) {

                    $testChunk = trim(
                        $currentChunk .
                        ' ' .
                        $word
                    );

                    if (
                        strlen($testChunk)
                        > 800
                    ) {

                        if (
                            $currentChunk !== ''
                        ) {

                            $chunks[] =
                                trim(
                                    $currentChunk
                                );
                        }

                        $currentChunk = $word;

                    } else {

                        $currentChunk =
                            $testChunk;
                    }
                }

                // Add last chunk

                if (
                    $currentChunk !== ''
                ) {

                    $chunks[] =
                        trim(
                            $currentChunk
                        );
                }

                /*
                |--------------------------------------------------------------------------
                | Generate Embeddings
                |--------------------------------------------------------------------------
                */

                foreach ($chunks as $chunk) {

                    $embedding =
                        $this->embeddingService
                            ->generateEmbedding($chunk);

                    DocumentChunk::create([

                        'document_id' =>
                            $document->id,

                        'content' =>
                            $chunk,

                        'page_number' =>
                            $pageNumber,

                        'embedding' =>
                            json_encode($embedding),

                    ]);
                }
            }
        }

        /*
        |--------------------------------------------------------------------------
        | TXT FILE
        |--------------------------------------------------------------------------
        */

        else {

            $fullPath =
                storage_path(
                    'app/private/' . $path
                );

            $text =
                file_get_contents($fullPath);

            $document->update([
                'content' => $text,
            ]);

            $words = preg_split(
                '/\s+/',
                $text
            );

            $chunks = [];

            $currentChunk = '';

            foreach ($words as $word) {

                $testChunk = trim(
                    $currentChunk .
                    ' ' .
                    $word
                );

                if (
                    strlen($testChunk)
                    > 800
                ) {

                    if (
                        $currentChunk !== ''
                    ) {

                        $chunks[] =
                            trim(
                                $currentChunk
                            );
                    }

                    $currentChunk = $word;

                } else {

                    $currentChunk =
                        $testChunk;
                }
            }

            if (
                $currentChunk !== ''
            ) {

                $chunks[] =
                    trim(
                        $currentChunk
                    );
            }

            foreach ($chunks as $chunk) {

                $embedding =
                    $this->embeddingService
                        ->generateEmbedding($chunk);

                DocumentChunk::create([

                    'document_id' =>
                        $document->id,

                    'content' =>
                        $chunk,

                    'page_number' =>
                        null,

                    'embedding' =>
                        json_encode($embedding),

                ]);
            }
        }

        return redirect('/')
            ->with(
                'success',
                'Document uploaded and indexed successfully!'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | ASK QUESTION
    |--------------------------------------------------------------------------
    */

    public function askQuestion(Request $request)
    {
        $request->validate([
            'question' =>
                'required|string|max:1000',
        ]);

        $document = Document::first();

        if (!$document) {

            return redirect('/')
                ->withErrors([
                    'document' =>
                        'Please upload a document first.'
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | STEP 1
        | Get previous conversation
        |--------------------------------------------------------------------------
        */

        $previousChats =
            QuestionHistory::latest()
                ->take(5)
                ->get()
                ->reverse();

        $conversation = '';

        foreach (
            $previousChats as $chat
        ) {

            $conversation .=
                "User: " .
                $chat->question .
                "\n";

            $conversation .=
                "Assistant: " .
                $chat->answer .
                "\n\n";
        }

        /*
        |--------------------------------------------------------------------------
        | STEP 2
        | Rewrite follow-up question
        |--------------------------------------------------------------------------
        */

        $rewrittenQuestion =
            $this->groqService
                ->rewriteQuestion(
                    $conversation,
                    $request->question
                );

        /*
        |--------------------------------------------------------------------------
        | STEP 3
        | Generate embedding for rewritten question
        |--------------------------------------------------------------------------
        */

        $questionEmbedding =
            $this->embeddingService
                ->generateEmbedding(
                    $rewrittenQuestion
                );

        /*
        |--------------------------------------------------------------------------
        | STEP 4
        | Get document chunks
        |--------------------------------------------------------------------------
        */

        $chunks =
            DocumentChunk::where(
                'document_id',
                $document->id
            )->get();

        $results = [];

        /*
        |--------------------------------------------------------------------------
        | STEP 5
        | Calculate similarity
        |--------------------------------------------------------------------------
        */

        foreach (
            $chunks as $chunk
        ) {

            $chunkEmbedding =
                json_decode(
                    $chunk->embedding,
                    true
                );

            if (
                !is_array($chunkEmbedding)
            ) {

                continue;
            }

            $score =
                $this->cosineSimilarity(
                    $questionEmbedding,
                    $chunkEmbedding
                );

            $results[] = [

                'text' =>
                    $chunk->content,

                'page' =>
                    $chunk->page_number,

                'score' =>
                    $score,

            ];
        }

        /*
        |--------------------------------------------------------------------------
        | STEP 6
        | Sort by similarity
        |--------------------------------------------------------------------------
        */

        usort(
            $results,
            function ($a, $b) {

                return
                    $b['score']
                    <=>
                    $a['score'];
            }
        );

        /*
        |--------------------------------------------------------------------------
        | STEP 7
        | Take top 5 chunks
        |--------------------------------------------------------------------------
        */

        $topChunks =
            array_slice(
                $results,
                0,
                5
            );

        /*
        |--------------------------------------------------------------------------
        | STEP 8
        | Build context
        |--------------------------------------------------------------------------
        */

        $context = '';

        foreach (
            $topChunks as $item
        ) {

            $page =
                $item['page']
                ?? 'Unknown';

            $context .=
                "Page {$page}:\n" .
                $item['text'] .
                "\n\n";
        }

        /*
        |--------------------------------------------------------------------------
        | STEP 9
        | Ask Groq
        |--------------------------------------------------------------------------
        */

        $answer =
            $this->groqService
                ->askQuestion(
                    $context,
                    $rewrittenQuestion
                );

        /*
        |--------------------------------------------------------------------------
        | STEP 10
        | Source page
        |--------------------------------------------------------------------------
        */

        $sourcePage =
            $topChunks[0]['page']
            ?? null;

        /*
        |--------------------------------------------------------------------------
        | STEP 11
        | Confidence score
        |--------------------------------------------------------------------------
        */

        $confidenceScore =
            isset($topChunks[0]['score'])
                ? round(
                    $topChunks[0]['score'] * 100,
                    2
                )
                : null;

        /*
        |--------------------------------------------------------------------------
        | STEP 12
        | Save conversation history
        |--------------------------------------------------------------------------
        */

        QuestionHistory::create([

            'document_id' =>
                $document->id,

            'question' =>
                $request->question,

            'answer' =>
                $answer,

            'source_page' =>
                $sourcePage,

            'confidence_score' =>
                $confidenceScore,

        ]);

        /*
        |--------------------------------------------------------------------------
        | STEP 13
        | Reload history
        |--------------------------------------------------------------------------
        */

        $histories =
            QuestionHistory::latest()
                ->get();

        /*
        |--------------------------------------------------------------------------
        | STEP 14
        | Return same Blade page
        |--------------------------------------------------------------------------
        */

        return view('document', [

            'document' =>
                $document,

            'question' =>
                $request->question,

            'answer' =>
                $answer,

            'histories' =>
                $histories,

        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | COSINE SIMILARITY
    |--------------------------------------------------------------------------
    */

    private function cosineSimilarity(
        array $vectorA,
        array $vectorB
    ): float {

        $dotProduct = 0;

        $magnitudeA = 0;

        $magnitudeB = 0;

        $length =
            min(
                count($vectorA),
                count($vectorB)
            );

        for (
            $i = 0;
            $i < $length;
            $i++
        ) {

            $dotProduct +=
                $vectorA[$i] *
                $vectorB[$i];

            $magnitudeA +=
                $vectorA[$i] *
                $vectorA[$i];

            $magnitudeB +=
                $vectorB[$i] *
                $vectorB[$i];
        }

        if (
            $magnitudeA == 0 ||
            $magnitudeB == 0
        ) {

            return 0;
        }

        return
            $dotProduct /
            (
                sqrt($magnitudeA) *
                sqrt($magnitudeB)
            );
    }
}
