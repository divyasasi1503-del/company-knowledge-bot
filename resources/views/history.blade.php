<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Email History</title>

    <style>

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            padding: 40px 20px;
            color: #222;
        }

        .container {
            max-width: 1000px;
            margin: auto;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 34px;
            margin-bottom: 10px;
        }

        .header p {
            color: #666;
        }

        .back-btn {
            display: inline-block;
            margin-bottom: 20px;
            padding: 10px 18px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }

        .history-card {
            background: white;
            padding: 25px;
            border-radius: 14px;
            margin-bottom: 20px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.07);
        }

        .history-card h2 {
            margin-bottom: 15px;
        }

        .info {
            margin-bottom: 8px;
            color: #555;
        }

        .email-content {
            background: #f9fafb;
            padding: 15px;
            border-radius: 8px;
            margin-top: 15px;
            white-space: pre-wrap;
            line-height: 1.6;
        }

        .delete-btn {
            margin-top: 15px;
            padding: 10px 18px;
            border: none;
            border-radius: 8px;
            background: #dc2626;
            color: white;
            cursor: pointer;
        }

        .delete-btn:hover {
            background: #b91c1c;
        }

        .empty {
            background: white;
            padding: 40px;
            text-align: center;
            border-radius: 14px;
            color: #777;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

    </style>

</head>

<body>

<div class="container">

    <div class="header">

        <h1>📜 Email History</h1>

        <p>View your previously generated emails</p>

    </div>


    <a href="/" class="back-btn">
        ← Generate New Email
    </a>


    @if(session('success'))

        <div class="success">
            ✅ {{ session('success') }}
        </div>

    @endif


    @forelse($histories as $history)

        <div class="history-card">

            <h2>
                {{ $history->subject }}
            </h2>

            <div class="info">
                <strong>To:</strong>
                {{ $history->recipient }}
            </div>

            <div class="info">
                <strong>Tone:</strong>
                {{ $history->tone }}
            </div>

            <div class="info">
                <strong>Created:</strong>
                {{ $history->created_at->format('d M Y, h:i A') }}
            </div>

            <div class="email-content">
                {{ $history->body }}
            </div>


            <form
                action="{{ route('email.history.delete', $history->id) }}"
                method="POST"
                onsubmit="return confirm('Are you sure you want to delete this email?');"
            >

                @csrf

                @method('DELETE')

                <button type="submit" class="delete-btn">
                    🗑️ Delete
                </button>

            </form>

        </div>

    @empty

        <div class="empty">

            📭 No email history yet.

            <br><br>

            Generate your first email to see it here.

        </div>

    @endforelse

</div>

</body>

</html>