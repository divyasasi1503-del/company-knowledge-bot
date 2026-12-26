<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>AI Gmail Generator</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            min-height: 100vh;
            padding: 40px 20px;
            color: #222;
        }

        .container {
            max-width: 900px;
            margin: auto;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 36px;
            margin-bottom: 10px;
        }

        .header p {
            color: #666;
            font-size: 16px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.08);
            margin-bottom: 25px;
        }

        .card h2 {
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 13px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 15px;
            outline: none;
            font-family: Arial, sans-serif;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #2563eb;
        }

        textarea {
            min-height: 130px;
            resize: vertical;
        }

        .generate-btn {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 8px;
            background: #2563eb;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        .generate-btn:hover {
            background: #1d4ed8;
        }

        .error-box {
            background: #fee2e2;
            color: #b91c1c;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .error-box p {
            margin-bottom: 5px;
        }

        .success-box {
            background: #dcfce7;
            color: #166534;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .email-result {
            margin-top: 10px;
        }

        .email-body {
            min-height: 300px;
            background: #f9fafb;
            line-height: 1.6;
        }

        .copy-btn {
            margin-top: 15px;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            background: #16a34a;
            color: white;
            font-size: 15px;
            cursor: pointer;
        }

        .copy-btn:hover {
            background: #15803d;
        }

        .clear-btn {
            margin-top: 15px;
            margin-left: 10px;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            background: #6b7280;
            color: white;
            font-size: 15px;
            cursor: pointer;
        }

        .clear-btn:hover {
            background: #4b5563;
        }

        .empty-message {
            text-align: center;
            color: #777;
            padding: 20px;
        }

        .footer {
            text-align: center;
            color: #888;
            margin-top: 20px;
            font-size: 14px;
        }

        .required {
            color: red;
        }

        @media (max-width: 600px) {
            body {
                padding: 20px 10px;
            }

            .card {
                padding: 20px;
            }

            .header h1 {
                font-size: 28px;
            }

            .clear-btn {
                margin-left: 0;
                margin-top: 10px;
            }
        }
    </style>
</head>

<body>
<a href="{{ route('email.history') }}"
   style="
       display:inline-block;
       margin-bottom:20px;
       padding:10px 18px;
       background:#111827;
       color:white;
       text-decoration:none;
       border-radius:8px;
   ">
    📜 History
</a>
<div class="container">

    <!-- HEADER -->
    <div class="header">
        <h1>🤖 AI Gmail Generator</h1>
        <p>Generate professional emails instantly using Groq AI</p>
    </div>


    <!-- FORM CARD -->
    <div class="card">

        <h2>✉️ Create Your Email</h2>


        <!-- ERRORS -->
        @if ($errors->any())

            <div class="error-box">

                @foreach ($errors->all() as $error)

                    <p>⚠️ {{ $error }}</p>

                @endforeach

            </div>

        @endif


        <!-- FORM -->
        <form action="/generate-email" method="POST">

            @csrf


            <!-- RECIPIENT -->
            <div class="form-group">

                <label for="recipient">
                    Recipient <span class="required">*</span>
                </label>

                <input
                    type="text"
                    name="recipient"
                    id="recipient"
                    placeholder="Example: HR Manager"
                    value="{{ old('recipient') }}"
                    required
                >

            </div>


            <!-- EMAIL PURPOSE -->
            <div class="form-group">

                <label for="purpose">
                    Email Purpose <span class="required">*</span>
                </label>

                <textarea
                    name="purpose"
                    id="purpose"
                    placeholder="Example: I want to apply for a software developer internship..."
                    required
                >{{ old('purpose') }}</textarea>

            </div>


            <!-- TONE -->
            <div class="form-group">

                <label for="tone">
                    Email Tone
                </label>

                <select name="tone" id="tone">

                    <option value="Professional"
                        {{ old('tone', 'Professional') == 'Professional' ? 'selected' : '' }}>
                        Professional
                    </option>

                    <option value="Friendly"
                        {{ old('tone') == 'Friendly' ? 'selected' : '' }}>
                        Friendly
                    </option>

                    <option value="Polite"
                        {{ old('tone') == 'Polite' ? 'selected' : '' }}>
                        Polite
                    </option>

                    <option value="Formal"
                        {{ old('tone') == 'Formal' ? 'selected' : '' }}>
                        Formal
                    </option>

                    <option value="Casual"
                        {{ old('tone') == 'Casual' ? 'selected' : '' }}>
                        Casual
                    </option>

                </select>

            </div>


            <!-- KEY POINTS -->
            <div class="form-group">

                <label for="key_points">
                    Key Points <span class="required">*</span>
                </label>

                <textarea
                    name="key_points"
                    id="key_points"
                    placeholder="Example: Mention my skills, experience and that my resume is attached..."
                    required
                >{{ old('key_points') }}</textarea>

            </div>


            <!-- GENERATE -->
            <button
                type="submit"
                class="generate-btn"
                id="generateButton"
            >
                ✨ Generate Email
            </button>

        </form>

    </div>


    <!-- GENERATED EMAIL -->
    @if(isset($email))

        <div class="card">

            <h2>✨ Generated Email</h2>

            <div class="email-result">


                <!-- SUBJECT -->
                <div class="form-group">

                    <label for="emailSubject">
                        Subject
                    </label>

                    <input
                        type="text"
                        id="emailSubject"
                        value="{{ $email['subject'] ?? '' }}"
                        readonly
                    >

                </div>


                <!-- BODY -->
                <div class="form-group">

                    <label for="emailBody">
                        Email Body
                    </label>

                    <textarea
                        id="emailBody"
                        class="email-body"
                        readonly
                    >{{ $email['body'] ?? '' }}</textarea>

                </div>


                <!-- BUTTONS -->
                <button
                    type="button"
                    class="copy-btn"
                    onclick="copyEmail()"
                >
                    📋 Copy Email
                </button>


                <button
                    type="button"
                    class="clear-btn"
                    onclick="clearResult()"
                >
                    🗑️ Clear
                </button>

            </div>

        </div>

    @else

        <!-- EMPTY RESULT -->
        <div class="card">

            <div class="empty-message">
                💡 Your AI-generated email will appear here.
            </div>

        </div>

    @endif


    <!-- FOOTER -->
    <div class="footer">
        AI Gmail Generator • Laravel + Groq AI
    </div>

</div>


<script>

    // Copy email
    function copyEmail() {

        const subject = document.getElementById('emailSubject').value;

        const body = document.getElementById('emailBody').value;

        const completeEmail =
            "Subject: " + subject + "\n\n" + body;

        navigator.clipboard.writeText(completeEmail)
            .then(function () {

                alert("✅ Email copied successfully!");

            })
            .catch(function () {

                alert("❌ Unable to copy email.");

            });
    }


    // Clear generated result
    function clearResult() {

        window.location.href = "/";

    }


    // Loading effect
    const form = document.querySelector("form");

    const generateButton =
        document.getElementById("generateButton");

    if (form) {

        form.addEventListener("submit", function () {

            generateButton.innerHTML = "⏳ Generating Email...";

            generateButton.disabled = true;

        });

    }

</script>

</body>

</html>