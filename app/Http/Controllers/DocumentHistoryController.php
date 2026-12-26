<?php

namespace App\Http\Controllers;

use App\Models\QuestionHistory;

class DocumentHistoryController extends Controller
{
    public function index()
    {
        $histories = QuestionHistory::latest()->get();

        return view('history', [
            'histories' => $histories,
        ]);
    }
}