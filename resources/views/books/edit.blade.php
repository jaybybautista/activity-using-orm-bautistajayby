<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Book — Library</title>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap"
        rel="stylesheet">
    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --bg: #F5F4F0;
            --surface: #FFFFFF;
            --border: #E2E0D8;
            --text-primary: #1A1916;
            --text-secondary: #6B6960;
            --text-meta: #9C9A93;
            --accent: #2D5BE3;
            --accent-hover: #1D47C8;
            --accent-soft: #F0F3FD;
            --input-focus: #2D5BE3;
            --radius: 10px;
            --shadow: 0 1px 3px rgba(0, 0, 0, .07), 0 4px 12px rgba(0, 0, 0, .05);
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background-color: var(--bg);
            color: var(--text-primary);
            min-height: 100vh;
            padding: 48px 24px;
        }

        .page {
            max-width: 560px;
            margin: 0 auto;
        }

        /* ── Header ── */
        .page-header {
            margin-bottom: 28px;
            padding-bottom: 24px;
            border-bottom: 1px solid var(--border);
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 0.8rem;
            color: var(--text-secondary);
            text-decoration: none;
            margin-bottom: 14px;
            transition: color 0.12s;
        }

        .back-link:hover {
            color: var(--accent);
        }

        .back-link svg {
            width: 14px;
            height: 14px;
        }

        .page-header h1 {
            font-size: 1.6rem;
            font-weight: 600;
            letter-spacing: -0.02em;
        }

        .page-header p {
            margin-top: 4px;
            font-size: 0.875rem;
            color: var(--text-secondary);
        }

        /* ── Card ── */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 32px;
        }

        /* ── Form fields ── */
        .field {
            margin-bottom: 22px;
        }

        .field:last-of-type {
            margin-bottom: 0;
        }

        label {
            display: block;
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.04em;
            color: var(--text-secondary);
            text-transform: uppercase;
            margin-bottom: 7px;
        }

        input[type="text"],
        input[type="date"] {
            width: 100%;
            padding: 10px 14px;
            font-size: 0.9rem;
            font-family: 'DM Sans', sans-serif;
            color: var(--text-primary);
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 7px;
            outline: none;
            transition: border-color 0.15s, box-shadow 0.15s, background 0.15s;
        }

        input[type="date"] {
            font-family: 'DM Mono', monospace;
            font-size: 0.85rem;
        }

        input[type="text"]:focus,
        input[type="date"]:focus {
            border-color: var(--input-focus);
            background: var(--surface);
            box-shadow: 0 0 0 3px rgba(45, 91, 227, 0.1);
        }

        input[type="text"]:hover:not(:focus),
        input[type="date"]:hover:not(:focus) {
            border-color: #C8C6BE;
        }

        /* ── Divider ── */
        .divider {
            border: none;
            border-top: 1px solid var(--border);
            margin: 28px 0;
        }

        /* ── Footer actions ── */
        .form-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
        }

        .btn-cancel {
            display: inline-flex;
            align-items: center;
            padding: 9px 18px;
            background: transparent;
            color: var(--text-secondary);
            border: 1px solid var(--border);
            border-radius: 7px;
            font-size: 0.875rem;
            font-weight: 500;
            font-family: 'DM Sans', sans-serif;
            text-decoration: none;
            transition: background 0.12s, border-color 0.12s, color 0.12s;
            white-space: nowrap;
        }

        .btn-cancel:hover {
            background: var(--bg);
            border-color: #C8C6BE;
            color: var(--text-primary);
        }

        .btn-save {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 22px;
            background: var(--accent);
            color: #fff;
            border: none;
            border-radius: 7px;
            font-size: 0.875rem;
            font-weight: 500;
            font-family: 'DM Sans', sans-serif;
            cursor: pointer;
            transition: background 0.15s, transform 0.1s;
            white-space: nowrap;
        }

        .btn-save:hover {
            background: var(--accent-hover);
        }

        .btn-save:active {
            transform: scale(0.98);
        }

        .btn-save svg {
            width: 14px;
            height: 14px;
        }

        /* ── Responsive ── */
        @media (max-width: 480px) {
            .card {
                padding: 22px;
            }

            .form-actions {
                flex-direction: column-reverse;
            }

            .btn-cancel,
            .btn-save {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>

<body>
    <div class="page">

        {{-- ── Header ── --}}
        <div class="page-header">
            <a href="{{ route('books.index') }}" class="back-link">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
                Back to All Books
            </a>
            <h1>Edit Book</h1>
            <p>Update the details below and save your changes.</p>
        </div>

        {{-- ── Form card ── --}}
        <div class="card">
            <form action="{{ route('books.update', $book->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="field">
                    <label for="title">Title</label>
                    <input type="text" id="title" name="title" value="{{ $book->title }}" placeholder="Enter book title"
                        required>
                </div>

                <div class="field">
                    <label for="author">Author</label>
                    <input type="text" id="author" name="author" value="{{ $book->author }}"
                        placeholder="Enter author name" required>
                </div>

                <div class="field">
                    <label for="published_date">Published Date</label>
                    <input type="date" id="published_date" name="published_date" value="{{ $book->published_date }}"
                        required>
                </div>

                <hr class="divider">

                <div class="form-actions">
                    <a href="{{ route('books.index') }}" class="btn-cancel">Cancel</a>
                    <button type="submit" class="btn-save">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        Save Changes
                    </button>
                </div>
            </form>
        </div>

    </div>
</body>

</html>
