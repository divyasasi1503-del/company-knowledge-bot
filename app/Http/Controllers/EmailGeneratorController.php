<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\GroqService;
use App\Models\Email;
use App\Models\Generated_email;
use App\Models\test;

class EmailGeneratorController extends Controller
{
    public function index()
    {
    
        return view('email-generator');
    }

    public function generate(Request $request, GroqService $groqService)
    {
        $request->validate([
            'recipient' => 'required|string|max:255',
            'purpose' => 'required|string|max:1000',
            'tone' => 'required|string|max:100',
            'key_points' => 'required|string|max:2000',
        ]);

        try {

            $result = $groqService->generateEmail(
                $request->recipient,
                $request->purpose,
                $request->tone,
                $request->key_points
            );

            $subject = '';
            $body = $result;

            if (preg_match('/SUBJECT:\s*(.*?)\s*BODY:\s*(.*)/is', $result, $matches)) {
                $subject = trim($matches[1]);
                $body = trim($matches[2]);
            }

            // Save generated email to history
            Generated_email::create([
                'recipient' => $request->recipient,
                'purpose' => $request->purpose,
                'tone' => $request->tone,
                'key_points' => $request->key_points,
                'subject' => $subject,
                'body' => $body,
            ]);

            return view('email-generator', [
                'email' => [
                    'subject' => $subject,
                    'body' => $body,
                ]
            ]);

        } catch (\Exception $e) {

            return back()
                ->withErrors([
                    'error' => $e->getMessage()
                ])
                ->withInput();
        }
    }

    // Show history
    public function history()
    {
        $histories = Generated_email::latest()->get();

        return view('history', [
            'histories' => $histories
        ]);
    }
    
    // Delete history
    public function deleteHistory($id)
    {
        $history = Generated_email::findOrFail($id);

        $history->delete();

        return redirect()
            ->route('email.history')
            ->with('success', 'Email history deleted successfully.');
    }
}