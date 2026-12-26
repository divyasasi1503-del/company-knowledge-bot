<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\OcrService;
use App\Services\GroqService;
use App\Models\ResumeAnalysis;

class ResumeAnalyzerController extends Controller
{
    public function index()
    {
        return view('resume-analyzer');
    }

    public function analyze(
        Request $request,
        OcrService $ocrService,
        GroqService $groqService
    ) {
        // Validate form
        $request->validate([
            'Resume' => 'required|mimes:pdf,jpg,jpeg,png|max:10240',
            'job_description' => 'nullable|string|max:10000',
        ]);

        // Get job description
        $jobDescription = $request->job_description;

        // Get uploaded resume
        $file = $request->file('Resume');

        // Store resume
        $path = $file->store('resumes');

        // Get full file path
        $fullPath = storage_path('app/private/' . $path);

        try {

            // Step 1: OCR
            $resumeText = $ocrService->extractText($fullPath);

            if (empty(trim($resumeText))) {
                return back()->withErrors([
                    'resume' => 'Could not extract text from this resume.'
                ]);
            }


            // Step 2: Groq AI Analysis
            $analysis = $groqService->analyzeResume(
                $resumeText,
                $jobDescription
            );


            // Step 3: Save analysis to database
            ResumeAnalysis::create([
                'resume_name' => $file->getClientOriginalName(),
                'resume_text' => $resumeText,
                'job_description' => $jobDescription,
                'analysis' => $analysis,
            ]);


            // Step 4: Show result
            return view('resume-analyzer', [
                'resumeText' => $resumeText,
                'analysis' => $analysis,
            ]);

        } catch (\Exception $e) {

            return back()->withErrors([
                'resume' => $e->getMessage()
            ]);

        }
    }
}