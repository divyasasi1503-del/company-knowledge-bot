<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Resume Analysis History</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f7fb;
            color: #1f2937;
        }

        /* =========================
           NAVBAR
        ========================== */

        .navbar {
            background: #111827;
            color: white;
            padding: 18px 7%;

            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 22px;
            font-weight: bold;
        }

        .nav-links {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .nav-link {
            color: white;
            text-decoration: none;
            background: #374151;
            padding: 9px 16px;
            border-radius: 8px;
        }

        .nav-link:hover {
            background: #4b5563;
        }


        /* =========================
           MAIN CONTAINER
        ========================== */

        .container {
            width: 90%;
            max-width: 1100px;
            margin: 40px auto;
        }


        /* =========================
           HEADER
        ========================== */

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 34px;
            margin-bottom: 10px;
        }

        .header p {
            color: #6b7280;
            margin: 0;
        }


        /* =========================
           HISTORY CARD
        ========================== */

        .history-card {
            background: white;
            padding: 25px;
            border-radius: 16px;
            margin-bottom: 18px;

            box-shadow:
                0 6px 20px rgba(0, 0, 0, 0.06);
        }


        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }


        .resume-name {
            font-size: 18px;
            font-weight: bold;
        }


        .date {
            color: #6b7280;
            font-size: 13px;
            margin-top: 6px;
        }


        /* =========================
           SCORES
        ========================== */

        .scores {
            display: flex;
            gap: 12px;
            margin-top: 18px;
            flex-wrap: wrap;
        }


        .score {
            background: #f3f4f6;
            padding: 12px 18px;
            border-radius: 10px;
            font-weight: bold;
        }


        /* =========================
           BUTTONS
        ========================== */

        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 18px;
        }


        .view-btn {
            display: inline-block;
            padding: 10px 18px;

            background: #111827;
            color: white;

            text-decoration: none;

            border-radius: 8px;
        }


        .view-btn:hover {
            background: #374151;
        }


        .delete-btn {
            padding: 10px 16px;

            border: none;

            border-radius: 8px;

            background: #dc2626;
            color: white;

            cursor: pointer;

            font-size: 14px;
        }


        .delete-btn:hover {
            background: #b91c1c;
        }


        /* =========================
           EMPTY STATE
        ========================== */

        .empty {
            background: white;

            padding: 50px;

            text-align: center;

            border-radius: 16px;

            color: #6b7280;

            box-shadow:
                0 6px 20px rgba(0, 0, 0, 0.06);
        }


        .empty h2 {
            color: #374151;
        }


        /* =========================
           RESPONSIVE
        ========================== */

        @media(max-width: 700px) {

            .navbar {
                padding: 15px 5%;
            }

            .logo {
                font-size: 18px;
            }

            .top {
                flex-direction: column;
                align-items: flex-start;
            }

            .container {
                width: 94%;
            }

            .header h1 {
                font-size: 28px;
            }

        }

    </style>

</head>


<body>


{{-- =====================================================
     NAVBAR
===================================================== --}}

<nav class="navbar">

    <div class="logo">
        🤖 AI Resume Analyzer
    </div>


    <div class="nav-links">

        <a
            href="/resume-analyzer"
            class="nav-link"
        >
            + New Analysis
        </a>

    </div>

</nav>



{{-- =====================================================
     MAIN CONTAINER
===================================================== --}}

<div class="container">


    {{-- HEADER --}}

    <div class="header">

        <h1>
            📚 Analysis History
        </h1>

        <p>
            View your previously analyzed resumes.
        </p>

    </div>



    {{-- =================================================
         HISTORY LIST
    ================================================== --}}

    @forelse($analyses as $analysis)


        <div class="history-card">


            {{-- TOP SECTION --}}

            <div class="top">

                <div>

                    <div class="resume-name">

                        📄

                        {{ $analysis->resume_name }}

                    </div>


                    <div class="date">

                        {{ $analysis->created_at->format('d M Y, h:i A') }}

                    </div>

                </div>

            </div>



            {{-- =================================================
                 GET ANALYSIS JSON
            ================================================== --}}

            @php

                $result = $analysis->analysis;

                if (is_string($result)) {
                    $result = json_decode($result, true);
                }

                $result = is_array($result)
                    ? $result
                    : [];

            @endphp



            {{-- =================================================
                 SCORES
            ================================================== --}}

            <div class="scores">


                {{-- ATS SCORE --}}

                <div class="score">

                    📊 ATS:

                    {{ $result['ats_score'] ?? 0 }}/100

                </div>



                {{-- OVERALL SCORE --}}

                <div class="score">

                    ⭐ Overall:

                    {{ $result['overall_score'] ?? 0 }}/100

                </div>



                {{-- JOB MATCH SCORE --}}

                @if(
                    isset($result['job_match_score'])
                    &&
                    $result['job_match_score'] !== null
                    &&
                    $result['job_match_score'] !== ''
                )

                    <div class="score">

                        🎯 Job Match:

                        {{ $result['job_match_score'] }}/100

                    </div>

                @endif


            </div>



            {{-- =================================================
                 ACTION BUTTONS
            ================================================== --}}

            <div class="actions">


                {{-- VIEW --}}

                <a
                    href="/resume-history/{{ $analysis->id }}"
                    class="view-btn"
                >

                    View Analysis →

                </a>



                {{-- DELETE --}}

                <form
                    action="/resume-history/{{ $analysis->id }}"
                    method="POST"
                    style="display:inline;"
                    onsubmit="
                        return confirm(
                            'Are you sure you want to delete this analysis?'
                        );
                    "
                >

                    @csrf

                    @method('DELETE')


                    <button
                        type="submit"
                        class="delete-btn"
                    >

                        🗑️ Delete

                    </button>

                </form>


            </div>


        </div>


    @empty


        {{-- =================================================
             EMPTY STATE
        ================================================== --}}

        <div class="empty">

            <h2>
                📭 No Analysis Found
            </h2>

            <p>
                You haven't analyzed any resumes yet.
            </p>


            <a
                href="/resume-analyzer"
                class="view-btn"
            >

                Analyze Your First Resume

            </a>

        </div>


    @endforelse


</div>


</body>

</html>