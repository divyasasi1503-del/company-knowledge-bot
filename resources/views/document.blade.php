
<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Knowledge Assistant</title>

    <style>
        * {
            box-sizing: border-box;
        }

        :root {
            --bg: #ffffff;
            --sidebar: #f9f9f9;
            --text: #202123;
            --muted: #777;
            --border: #e5e5e5;
            --input: #ffffff;
            --hover: #eeeeee;
            --user: #f4f4f4;
            --accent: #10a37f;
        }

        [data-theme="dark"] {
            --bg: #212121;
            --sidebar: #171717;
            --text: #ececec;
            --muted: #a0a0a0;
            --border: #383838;
            --input: #303030;
            --hover: #303030;
            --user: #303030;
            --accent: #10a37f;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: var(--bg);
            color: var(--text);
            transition: background .2s, color .2s;
        }

        /* SIDEBAR */

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 260px;
            height: 100vh;
            background: var(--sidebar);
            padding: 18px 14px;
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            z-index: 10;
        }

        .brand {
            font-size: 19px;
            font-weight: bold;
            padding: 12px 8px 25px;
        }

        .side-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px;
            margin-bottom: 7px;
            border-radius: 9px;
            color: var(--text);
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .side-link:hover {
            background: var(--hover);
        }

        .side-heading {
            font-size: 12px;
            color: var(--muted);
            padding: 22px 12px 10px;
            text-transform: uppercase;
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid var(--border);
            padding-top: 15px;
        }

        .document-info {
            font-size: 12px;
            color: var(--muted);
            padding: 12px;
            word-break: break-word;
        }

        /* MAIN */

        .main {
            margin-left: 260px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            height: 65px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            background: var(--bg);
        }

        .topbar h3 {
            font-size: 17px;
            font-weight: 600;
        }

        .theme-btn {
            border: 1px solid var(--border);
            background: var(--input);
            color: var(--text);
            padding: 10px 14px;
            border-radius: 9px;
            cursor: pointer;
        }

        /* CHAT AREA */

        .chat-area {
            width: 100%;
            max-width: 850px;
            margin: 0 auto;
            padding: 25px 20px 160px;
            flex: 1;
        }

        .document-box {
            background: var(--sidebar);
            border: 1px solid var(--border);
            padding: 16px;
            border-radius: 12px;
            margin-bottom: 30px;
        }

        .document-box p {
            color: var(--muted);
            margin-bottom: 0;
            font-size: 14px;
        }

        .message {
            margin: 28px 0;
            display: flex;
            gap: 15px;
            align-items: flex-start;
        }

        .message.user {
            justify-content: flex-end;
        }

        .avatar {
            width: 36px;
            height: 36px;
            min-width: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--accent);
            color: white;
        }

        .message.user .avatar {
            background: #2563eb;
            order: 2;
        }

        .message-content {
            max-width: 85%;
            line-height: 1.8;
            font-size: 15px;
            overflow-wrap: anywhere;
        }

        .message.user .message-content {
            background: var(--user);
            padding: 12px 18px;
            border-radius: 18px;
        }

        .message-title {
            font-weight: bold;
            font-size: 13px;
            margin-bottom: 7px;
        }

        .answer {
            white-space: pre-wrap;
        }

        .source {
            color: var(--muted);
            font-size: 12px;
            margin-top: 12px;
        }

        /* EMPTY CHAT */

        .empty-chat {
            text-align: center;
            padding: 100px 15px;
        }

        .empty-icon {
            font-size: 45px;
            margin-bottom: 15px;
        }

        .empty-chat h1 {
            font-size: 27px;
        }

        .empty-chat p {
            color: var(--muted);
        }

        /* INPUT AREA */

        .input-area {
            position: fixed;
            bottom: 0;
            left: 260px;
            right: 0;
            padding: 18px 20px 12px;
            background: var(--bg);
            border-top: 1px solid var(--border);
            z-index: 5;
        }

        .input-wrapper {
            max-width: 800px;
            margin: auto;
            display: flex;
            align-items: flex-end;
            gap: 10px;
            background: var(--input);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 10px 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,.04);
        }

        textarea {
            flex: 1;
            border: none;
            outline: none;
            resize: none;
            background: transparent;
            color: var(--text);
            font-family: inherit;
            font-size: 15px;
            padding: 12px 5px;
            min-height: 42px;
            max-height: 130px;
        }

        textarea::placeholder {
            color: var(--muted);
        }

        .send-btn {
            width: 42px;
            height: 42px;
            border: none;
            border-radius: 12px;
            background: var(--accent);
            color: white;
            font-size: 20px;
            cursor: pointer;
        }

        .send-btn:hover {
            opacity: .85;
        }

        .send-btn:disabled {
            opacity: .5;
        }

        .input-note {
            text-align: center;
            font-size: 11px;
            color: var(--muted);
            margin-top: 10px;
        }

        /* UPLOAD */

        .upload-card {
            max-width: 600px;
            margin: 100px auto;
            padding: 30px;
            border: 1px solid var(--border);
            border-radius: 15px;
            background: var(--sidebar);
        }

        .upload-card h2 {
            margin-top: 0;
        }

        .upload-card input {
            width: 100%;
            padding: 15px;
            margin: 15px 0;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: var(--input);
            color: var(--text);
        }

        .upload-card button {
            background: var(--accent);
            border: none;
            padding: 12px 20px;
            color: white;
            border-radius: 9px;
            cursor: pointer;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .menu-btn {
            display: none;
            background: transparent;
            border: none;
            color: var(--text);
            font-size: 23px;
            cursor: pointer;
        }

        @media(max-width: 700px) {

            .sidebar {
                transform: translateX(-100%);
                transition: transform .25s;
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .main {
                margin-left: 0;
            }

            .input-area {
                left: 0;
                padding: 12px;
            }

            .menu-btn {
                display: block;
            }

            .topbar {
                padding: 0 15px;
                gap: 10px;
            }

            .chat-area {
                padding: 15px 12px 150px;
            }

            .message-content {
                max-width: 90%;
                font-size: 14px;
            }

            .empty-chat {
                padding-top: 70px;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->

    <aside class="sidebar" id="sidebar">

        <div class="brand">
            🤖 Company AI
        </div>

        <a href="/?new=1" class="side-link">
            ✚ New Chat
        </a>

        <a href="/chat-history" class="side-link">
            📚 Chat History
        </a>

        <div class="side-heading">
            Workspace
        </div>

        @if($document)
            <div class="document-info">
                📄 Uploaded Document

                <p>{{ $document->name }}</p>
            </div>
        @endif

        <div class="sidebar-bottom">

            <button class="side-link"
                    style="width:100%;border:0;background:transparent;color:var(--text)"
                    onclick="toggleTheme()">

                🌙 / ☀️ Change Theme

            </button>

            <a href="/email-generator" class="side-link">
                ✉ Email Generator
            </a>

            <a href="/resume-analyzer" class="side-link">
                📄 Resume Analyzer
            </a>

        </div>

    </aside>


    <!-- MAIN -->

    <main class="main">

        <header class="topbar">

            <div style="display:flex;align-items:center;gap:12px">

                <button class="menu-btn"
                        onclick="toggleSidebar()">
                    ☰
                </button>

                <h3>Company Knowledge Assistant</h3>

            </div>

            <button class="theme-btn" onclick="toggleTheme()">
                ☀️ / 🌙
            </button>

        </header>


        <section class="chat-area">

            @if(session('success'))
                <div class="success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="error">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif


            @if(!$document)

                <div class="upload-card">

                    <h2>📄 Upload Company Document</h2>

                    <p>
                        Upload your company PDF or text document
                        to start asking questions with AI.
                    </p>

                    <form action="/upload-document"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf

                        <input type="file"
                               name="document"
                               accept=".pdf,.txt"
                               required>

                        <button type="submit">
                            Upload & Analyze
                        </button>

                    </form>

                </div>

            @else

                <div class="document-box">

                    <strong>
                        📄 {{ $document->name }}
                    </strong>

                    <p>
                        Document processed successfully.
                        You can now ask questions.
                    </p>

                </div>


                @if(!request()->boolean('new')
                    && isset($histories)
                    && $histories->count() > 0)

                    @foreach($histories as $history)

                        <!-- USER MESSAGE -->

                        <div class="message user">

                            <div class="message-content">
                                {{ $history->question }}
                            </div>

                            <div class="avatar">
                                👤
                            </div>

                        </div>


                        <!-- AI RESPONSE -->

                        <div class="message">

                            <div class="avatar">
                                🤖
                            </div>

                            <div class="message-content">

                                <div class="message-title">
                                    Company Knowledge Assistant
                                </div>

                                <div class="answer">
                                    {{ $history->answer }}
                                </div>

                                @if($history->source_page)
                                    <div class="source">
                                        📄 Source Page:
                                        {{ $history->source_page }}
                                    </div>
                                @endif

                                @if($history->confidence_score !== null)
                                    <div class="source">
                                        🎯 Similarity:
                                        {{ $history->confidence_score }}%
                                    </div>
                                @endif

                                <div class="source">
                                    🕒 {{ $history->created_at->format('d M Y, h:i A') }}
                                </div>

                            </div>

                        </div>

                    @endforeach

                @else

                    <div class="empty-chat">

                        <div class="empty-icon">🤖</div>

                        <h1>How can I help you today?</h1>

                        <p>
                            Ask anything about your uploaded company document.
                        </p>

                        <p>
                            Example: Who is Divya?
                        </p>

                    </div>

                @endif

            @endif

        </section>


        <!-- FIXED INPUT -->

        @if($document)

            <div class="input-area">

                <form action="/ask-question"
                      method="POST"
                      id="questionForm">

                    @csrf

                    <div class="input-wrapper">

                        <textarea
                            name="question"
                            id="question"
                            placeholder="Ask anything about your company document..."
                            rows="1"
                            required></textarea>

                        <button type="submit"
                                class="send-btn"
                                id="sendBtn">
                            ➤
                        </button>

                    </div>

                </form>

                <div class="input-note">
                    Company Knowledge Assistant can make mistakes.
                    Verify important information.
                </div>

            </div>

        @endif

    </main>


    <script>

        // THEME MANAGEMENT

        function toggleTheme() {

            const html = document.documentElement;

            const currentTheme = html.getAttribute('data-theme');

            const newTheme =
                currentTheme === 'light' ? 'dark' : 'light';

            html.setAttribute('data-theme', newTheme);

            localStorage.setItem('companyBotTheme', newTheme);

        }


        // LOAD SAVED THEME

        const savedTheme = localStorage.getItem('companyBotTheme');

        if (savedTheme) {
            document.documentElement.setAttribute(
                'data-theme',
                savedTheme
            );
        }


        // MOBILE SIDEBAR

        function toggleSidebar() {

            document.getElementById('sidebar')
                .classList.toggle('open');

        }


        // TEXTAREA AUTO RESIZE

        const textarea = document.getElementById('question');

        if (textarea) {

            textarea.addEventListener('input', function() {

                this.style.height = 'auto';

                this.style.height =
                    Math.min(this.scrollHeight, 130) + 'px';

            });

        }


        // LOADING INDICATOR

        const form = document.getElementById('questionForm');

        if (form) {

            form.addEventListener('submit', function() {

                const btn = document.getElementById('sendBtn');

                btn.disabled = true;

                btn.innerHTML = '...';

            });

        }

    </script>

</body>
</html>
