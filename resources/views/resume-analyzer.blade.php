<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>AI Resume Analyzer</title>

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

        /* NAVBAR */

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

        .nav-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .badge {
            background: #374151;
            padding: 8px 14px;
            border-radius: 20px;
            font-size: 13px;
        }

        .history-btn {
            background: white;
            color: #111827;
            padding: 9px 15px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
        }

        .history-btn:hover {
            background: #e5e7eb;
        }

        /* MAIN */

        .container {
            width: 90%;
            max-width: 1100px;
            margin: 40px auto;
        }

        .hero {
            text-align: center;
            margin-bottom: 35px;
        }

        .hero h1 {
            font-size: 38px;
            margin-bottom: 10px;
        }

        .hero p {
            color: #6b7280;
            font-size: 17px;
        }

        /* CARD */

        .card {
            background: white;
            border-radius: 18px;
            padding: 30px;
            margin-bottom: 25px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.06);
        }

        .card h2 {
            margin-top: 0;
        }

        /* FORM */

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input[type="file"] {
            width: 100%;
            padding: 14px;
            border: 2px dashed #d1d5db;
            border-radius: 10px;
            background: #fafafa;
        }

        textarea {
            width: 100%;
            padding: 14px;
            border: 1px solid #d1d5db;
            border-radius: 10px;
            resize: vertical;
            font-family: Arial, sans-serif;
        }

        textarea:focus,
        input:focus {
            outline: none;
            border-color: #111827;
        }

        .analyze-btn {
            width: 100%;
            padding: 15px;
            background: #111827;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        .analyze-btn:hover {
            background: #374151;
        }

        /* ALERT */

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 14px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 14px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        /* SCORES */

        .scores {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 20px;
        }

        .score-card {
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            background: #f3f4f6;
        }

        .score-card h3 {
            margin: 0;
            font-size: 15px;
            color: #6b7280;
        }

        .score-number {
            font-size: 38px;
            font-weight: bold;
            margin-top: 10px;
        }

        /* RESULTS */

        .result-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .result-box {
            background: #f9fafb;
            padding: 20px;
            border-radius: 14px;
        }

        .result-box h3 {
            margin-top: 0;
        }

        .result-box ul {
            padding-left: 20px;
        }

        .result-box li {
            margin-bottom: 8px;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        .text-content {
            line-height: 1.7;
        }

        /* FOOTER */

        footer {
            text-align: center;
            padding: 30px;
            color: #6b7280;
            font-size: 14px;
        }

        /* MOBILE */

        @media(max-width: 768px) {

            .scores {
                grid-template-columns: 1fr;
            }

            .result-grid {
                grid-template-columns: 1fr;
            }

            .hero h1 {
                font-size: 30px;
            }

            .navbar {
                padding: 15px 5%;
            }

            .badge {
                display: none;
            }

            .nav-right {
                gap: 0;
            }
        }
    </style>
</head>

<body>

<!-- ================= NAVBAR ================= -->

<nav class="navbar">

    <div class="logo">
        🤖 AI Resume Analyzer
    </div>

    <div class="nav-right">

        <span class="badge">
            OCR + Groq AI
        </span>

        <a href="/history" class="history-btn">
            📚 History
        </a>

    </div>

</nav>


<!-- ================= MAIN ================= -->

<div class="container">


    <!-- HERO -->

    <div class="hero">

        <h1>
            Analyze Your Resume with AI
        </h1>

        <p>
            Upload your resume and compare it with a job description using AI.
        </p>

    </div>


    <!-- ================= UPLOAD CARD ================= -->

    <div class="card">

        <h2>
            📄 Resume Analysis
        </h2>

        <p style="color:#6b7280;">
            Upload your resume and optionally provide a job description.
        </p>


        <!-- ERROR -->

        @if($errors->any())

            <div class="error">

                {{ $errors->first() }}

            </div>

        @endif


        <!-- SUCCESS -->

        @if(session('success'))

            <div class="success">

                {{ session('success') }}

            </div>

        @endif


        <!-- FORM -->

        <form
            action="/analyze-resume"
            method="POST"
            enctype="multipart/form-data"
        >

            @csrf


            <!-- RESUME -->

            <div class="form-group">

                <label>
                    📎 Upload Resume
                </label>

                <input
                    type="file"
                    name="Resume"
                    accept=".pdf,.jpg,.jpeg,.png"
                    required
                >

            </div>


            <!-- JOB DESCRIPTION -->

            <div class="form-group">

                <label>
                    💼 Job Description
                </label>

                <textarea
                    name="job_description"
                    rows="8"
                    placeholder="Paste the job description here..."
                >{{ old('job_description') }}</textarea>

            </div>


            <!-- BUTTON -->

            <button
                type="submit"
                class="analyze-btn"
            >
                🔍 Analyze Resume
            </button>

        </form>

    </div>


    <!-- ================= OCR TEXT ================= -->

    @if(isset($resumeText))

        <div class="card">

            <h2>
                📄 Extracted Resume Text
            </h2>

            <textarea
                rows="12"
                readonly
            >{{ $resumeText }}</textarea>

        </div>

    @endif


    <!-- ================= AI RESULT ================= -->

    @if(isset($analysis))

        <!-- SCORES -->

        <div class="card">

            <h2>
                🤖 AI Analysis Result
            </h2>


            <div class="scores">


                <!-- ATS -->

                <div class="score-card">

                    <h3>
                        📊 ATS SCORE
                    </h3>

                    <div class="score-number">

                        {{ $analysis['ats_score'] ?? 0 }}/100

                    </div>

                </div>


                <!-- OVERALL -->

                <div class="score-card">

                    <h3>
                        ⭐ OVERALL SCORE
                    </h3>

                    <div class="score-number">

                        {{ $analysis['overall_score'] ?? 0 }}/100

                    </div>

                </div>


                <!-- JOB MATCH -->

                @if(!empty($analysis['job_match_score']))

                    <div class="score-card">

                        <h3>
                            🎯 JOB MATCH
                        </h3>

                        <div class="score-number">

                            {{ $analysis['job_match_score'] }}/100

                        </div>

                    </div>

                @endif


            </div>

        </div>


        <!-- ================= SUMMARY ================= -->

        <div class="card">

            <div class="result-box full-width">

                <h3>
                    📋 Professional Summary
                </h3>

                <div class="text-content">

                    @if(is_array($analysis['summary'] ?? null))

                        {{ implode(', ', $analysis['summary']) }}

                    @else

                        {{ $analysis['summary'] ?? 'Not available' }}

                    @endif

                </div>

            </div>

        </div>


        <!-- ================= RESUME DETAILS ================= -->

        <div class="card">

            <h2>
                📊 Resume Details
            </h2>


            <div class="result-grid">


                <!-- SKILLS -->

                <div class="result-box">

                    <h3>
                        🛠️ Skills
                    </h3>

                    <ul>

                        @forelse($analysis['skills'] ?? [] as $skill)

                            <li>

                                {{ is_array($skill)
                                    ? implode(', ', $skill)
                                    : $skill }}

                            </li>

                        @empty

                            <li>
                                No skills found.
                            </li>

                        @endforelse

                    </ul>

                </div>


                <!-- EDUCATION -->

                <div class="result-box">

                    <h3>
                        🎓 Education
                    </h3>

                    <ul>

                        @forelse($analysis['education'] ?? [] as $education)

                            <li>

                                {{ is_array($education)
                                    ? implode(', ', $education)
                                    : $education }}

                            </li>

                        @empty

                            <li>
                                No education details found.
                            </li>

                        @endforelse

                    </ul>

                </div>


                <!-- EXPERIENCE -->

                <div class="result-box">

                    <h3>
                        💼 Experience
                    </h3>

                    <ul>

                        @forelse($analysis['experience'] ?? [] as $experience)

                            <li>

                                {{ is_array($experience)
                                    ? implode(', ', $experience)
                                    : $experience }}

                            </li>

                        @empty

                            <li>
                                No experience details found.
                            </li>

                        @endforelse

                    </ul>

                </div>


                <!-- STRENGTHS -->

                <div class="result-box">

                    <h3>
                        💪 Strengths
                    </h3>

                    <ul>

                        @forelse($analysis['strengths'] ?? [] as $strength)

                            <li>

                                {{ is_array($strength)
                                    ? implode(', ', $strength)
                                    : $strength }}

                            </li>

                        @empty

                            <li>
                                No strengths found.
                            </li>

                        @endforelse

                    </ul>

                </div>


                <!-- WEAKNESSES -->

                <div class="result-box">

                    <h3>
                        ⚠️ Weaknesses
                    </h3>

                    <ul>

                        @forelse($analysis['weaknesses'] ?? [] as $weakness)

                            <li>

                                {{ is_array($weakness)
                                    ? implode(', ', $weakness)
                                    : $weakness }}

                            </li>

                        @empty

                            <li>
                                No weaknesses found.
                            </li>

                        @endforelse

                    </ul>

                </div>


                <!-- MISSING SKILLS -->

                <div class="result-box">

                    <h3>
                        📚 Missing Skills
                    </h3>

                    <ul>

                        @forelse($analysis['missing_skills'] ?? [] as $skill)

                            <li>

                                {{ is_array($skill)
                                    ? implode(', ', $skill)
                                    : $skill }}

                            </li>

                        @empty

                            <li>
                                No missing skills found.
                            </li>

                        @endforelse

                    </ul>

                </div>


                <!-- MATCHING JOB SKILLS -->

                @if(!empty($analysis['job_match_score']))

                    <div class="result-box">

                        <h3>
                            ✅ Matching Job Skills
                        </h3>

                        <ul>

                            @forelse($analysis['matching_skills'] ?? [] as $skill)

                                <li>

                                    {{ is_array($skill)
                                        ? implode(', ', $skill)
                                        : $skill }}

                                </li>

                            @empty

                                <li>
                                    No matching skills found.
                                </li>

                            @endforelse

                        </ul>

                    </div>


                    <!-- MISSING JOB SKILLS -->

                    <div class="result-box">

                        <h3>
                            ❌ Missing Job Skills
                        </h3>

                        <ul>

                            @forelse($analysis['missing_job_skills'] ?? [] as $skill)

                                <li>

                                    {{ is_array($skill)
                                        ? implode(', ', $skill)
                                        : $skill }}

                                </li>

                            @empty

                                <li>
                                    No missing job skills found.
                                </li>

                            @endforelse

                        </ul>

                    </div>

                @endif


            </div>

        </div>


        <!-- ================= RECOMMENDATIONS ================= -->

        <div class="card">

            <h2>
                💡 AI Recommendations
            </h2>

            <div class="result-box">

                <ul>

                    @forelse($analysis['recommendations'] ?? [] as $recommendation)

                        <li>

                            {{ is_array($recommendation)
                                ? implode(', ', $recommendation)
                                : $recommendation }}

                        </li>

                    @empty

                        <li>
                            No recommendations found.
                        </li>

                    @endforelse

                </ul>

            </div>

        </div>


        <!-- ================= JOB RECOMMENDATIONS ================= -->

        @if(!empty($analysis['job_match_score']))

            <div class="card">

                <h2>
                    🎯 Job-Specific Recommendations
                </h2>

                <div class="result-box">

                    <ul>

                        @forelse($analysis['job_recommendations'] ?? [] as $recommendation)

                            <li>

                                {{ is_array($recommendation)
                                    ? implode(', ', $recommendation)
                                    : $recommendation }}

                            </li>

                        @empty

                            <li>
                                No job-specific recommendations found.
                            </li>

                        @endforelse

                    </ul>

                </div>

            </div>

        @endif


    @endif


</div>


<!-- ================= FOOTER ================= -->

<footer>

    AI Resume Analyzer
    • Laravel + OCR + Groq AI
    • Analysis History

</footer>

</body>

</html>