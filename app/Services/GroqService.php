<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GroqService
{
    
    public function generateEmail(
         string $recipient,
        string $purpose,
        string $tone,
        string $keyPoints
    ): string {

        $prompt = "
You are an expert professional email writer.

Create a professional email using these details:

Recipient: {$recipient}

Purpose:
{$purpose}

Tone:
{$tone}

Key Points:
{$keyPoints}

Return ONLY this format:

SUBJECT:
Write the email subject here

BODY:
Write the complete email body here

Do not add any explanation outside this format.
";

        $response = Http::withToken(
            config('services.groq.key')
        )->post(
            'https://api.groq.com/openai/v1/chat/completions',
            [
                'model' => 'openai/gpt-oss-120b',

                'messages' => [
                    [
                        'role' => 'system',
                        'content' =>
                            'You are a professional email writing assistant.'
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt
                    ],
                ],

                'temperature' => 0.7,
                'max_tokens' => 1000,
            ]
        );

        if ($response->failed()) {
            throw new \Exception(
                'Groq Email Error: ' . $response->body()
            );
        }

        return trim(
            $response->json(
                'choices.0.message.content'
            )
        );
    }

    public function rewriteQuestion(
        string $conversation,
        string $question
    ): string {

        $prompt = "
You are a conversational question rewriting assistant.

Your job is to understand the user's latest question
using the previous conversation.

Resolve references such as:

- he
- she
- they
- him
- her
- his
- this employee
- that person
- this person
- his manager
- her manager
- their department

Rewrite the latest question into a complete,
standalone question.

IMPORTANT:

1. Do NOT answer the question.
2. Return ONLY the rewritten question.
3. If the latest question is already complete,
   return it unchanged.
4. If there is no previous conversation,
   return the latest question unchanged.
5. Do not add explanations.

Previous Conversation:

{$conversation}

Latest User Question:

{$question}

Return ONLY the rewritten question.
";

        $response = Http::withToken(
            config('services.groq.key')
        )->post(
            'https://api.groq.com/openai/v1/chat/completions',
            [
                'model' => 'openai/gpt-oss-120b',

                'temperature' => 0,

                'messages' => [
                    [
                        'role' => 'system',
                        'content' =>
                            'You rewrite follow-up questions using conversation context.'
                    ],

                    [
                        'role' => 'user',
                        'content' => $prompt
                    ],
                ],
            ]
        );

        if ($response->failed()) {

            throw new \Exception(
                'Groq Question Rewrite Error: ' .
                $response->body()
            );
        }

        return trim(
            $response->json(
                'choices.0.message.content'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Ask Question From RAG Context
    |--------------------------------------------------------------------------
    */

    public function askQuestion(
        string $context,
        string $question
    ): string {

        $prompt = "
You are a Company Knowledge Assistant.

Answer the user's question ONLY using the
company document information provided below.

Do not use outside knowledge.

If the answer is not available in the provided
company information, say exactly:

This information is not available in the company document.

Company Document Information:

{$context}

User Question:

{$question}

Instructions:

- Give a clear and concise answer.
- Use only the provided company information.
- Do not invent employee details.
- Do not guess missing information.
- If the information is unavailable, say so.
";

        $response = Http::withToken(
            config('services.groq.key')
        )->post(
            'https://api.groq.com/openai/v1/chat/completions',
            [
                'model' => 'openai/gpt-oss-120b',

                'temperature' => 0.2,

                'messages' => [
                    [
                        'role' => 'system',
                        'content' =>
                            'You are a helpful and accurate company knowledge assistant.'
                    ],

                    [
                        'role' => 'user',
                        'content' => $prompt
                    ],
                ],
            ]
        );

        if ($response->failed()) {

            throw new \Exception(
                'Groq API Error: ' .
                $response->body()
            );
        }

        return trim(
            $response->json(
                'choices.0.message.content'
            )
        );
    }


    public function analyzeResume(
        string $resumeText,
        ?string $jobDescription = null
    ): array {

        $jobSection = '';

        if (!empty(trim($jobDescription))) {

            $jobSection = "
JOB DESCRIPTION:
{$jobDescription}

Compare the resume with this job description and evaluate:

- Job match score out of 100
- Skills that match the job
- Skills required by the job but missing from the resume
- Recommendations to improve the resume for this job
";
        }

        $prompt = "
You are an expert AI Resume Analyzer.

Analyze the following resume professionally.

RESUME:
{$resumeText}

{$jobSection}

Evaluate:

1. Professional summary
2. Technical and soft skills
3. Education
4. Work experience
5. Strengths
6. Weaknesses
7. Missing or recommended skills
8. ATS score out of 100
9. Overall resume score out of 100
10. Specific improvement recommendations

If a job description is provided, also evaluate:

11. Job match score out of 100
12. Matching skills
13. Missing job skills
14. Job-specific recommendations

Return ONLY valid JSON in this format:

{
    \"summary\": \"\",
    \"skills\": [],
    \"education\": [],
    \"experience\": [],
    \"strengths\": [],
    \"weaknesses\": [],
    \"missing_skills\": [],
    \"ats_score\": 0,
    \"overall_score\": 0,
    \"job_match_score\": 0,
    \"matching_skills\": [],
    \"missing_job_skills\": [],
    \"recommendations\": [],
    \"job_recommendations\": []
}
";

        $response = Http::withToken(
            config('services.groq.key')
        )->post(
            'https://api.groq.com/openai/v1/chat/completions',
            [
                'model' => 'openai/gpt-oss-120b',

                'messages' => [
                    [
                        'role' => 'system',
                        'content' =>
                            'You are a professional resume analysis AI.'
                    ],

                    [
                        'role' => 'user',
                        'content' => $prompt
                    ],
                ],

                'temperature' => 0.2,

                'response_format' => [
                    'type' => 'json_object'
                ],
            ]
        );

        if ($response->failed()) {

            throw new \Exception(
                'Groq Resume Error: ' .
                $response->body()
            );
        }

        $content = $response->json(
            'choices.0.message.content'
        );

        $analysis = json_decode(
            $content,
            true
        );

        if (!is_array($analysis)) {

            throw new \Exception(
                'Invalid response received from Groq.'
            );
        }

        return $analysis;
    }
}