<?php

namespace App\Http\Controllers;

use App\Models\ResumeAnalysis;

class ResumeHistoryController extends Controller
{
    public function index()
    {
        $analyses = ResumeAnalysis::latest()->get();

        return view('history', [
            'analyses' => $analyses,
        ]);
    }

    public function show($id)
    {
        $analysis = ResumeAnalysis::findOrFail($id);

        return view('history-detail', [
            'analysis' => $analysis,
        ]);
    }

    public function destroy($id)
    {
        $analysis = ResumeAnalysis::findOrFail($id);

        $analysis->delete();

        return redirect('/resume-history')->with(
            'success',
            'Analysis deleted successfully!'
        );
    }
}