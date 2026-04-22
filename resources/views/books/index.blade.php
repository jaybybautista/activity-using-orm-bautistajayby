<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Books — Library</title>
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
            --danger: #C93434;
            --danger-hover: #FDF0F0;
            --row-hover: #FAFAF8;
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
            max-width: 860px;
            margin: 0 auto;
        }

        /* ── Header ── */
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 28px;
            padding-bottom: 24px;
            border-bottom: 1px solid var(--border);
        }

        .page-header-left h1 {
            font-size: 1.6rem;
            font-weight: 600;
            letter-spacing: -0.02em;
        }

        .page-header-left p {
            margin-top: 4px;
            font-size: 0.875rem;
            color: var(--text-secondary);
        }

        /* ── Add New Book button ── */
        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 18px;
            background: var(--accent);
            color: #fff;
            border-radius: 7px;
            font-size: 0.875rem;
            font-weight: 500;
            font-family: 'DM Sans', sans-serif;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: background 0.15s, transform 0.1s;
            white-space: nowrap;
        }

        .btn-primary:hover {
            background: var(--accent-hover);
        }

        .btn-primary:active {
            transform: scale(0.98);
        }

        .btn-primary svg {
            width: 15px;
            height: 15px;
        }

        /* ── Card wrapper ── */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        /* ── Empty state ── */
        .empty-state {
            padding: 56px 24px;
            text-align: center;
            color: var(--text-secondary);
        }

        .empty-state svg {
            width: 40px;
            height: 40px;
            color: var(--border);
            margin-bottom: 12px;
        }

        .empty-state p {
            font-size: 0.9rem;
        }

        /* ── Table ── */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead tr {
            background: var(--bg);
            border-bottom: 1px solid var(--border);
        }

        thead th {
            padding: 11px 20px;
            text-align: left;
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.09em;
            text-transform: uppercase;
            color: var(--text-secondary);
        }

        tbody tr {
            border-bottom: 1px solid var(--border);
            transition: background 0.1s;
        }

        tbody tr:last-child {
            border-bottom: none;
        }

        tbody tr:hover {
            background: var(--row-hover);
        }

        td {
            padding: 15px 20px;
            vertical-align: middle;
        }

        /* ── Book title ── */
        .book-title {
            font-weight: 500;
            font-size: 0.9rem;
            color: var(--text-primary);
        }

        .book-author {
            margin-top: 2px;
            font-size: 0.8rem;
            color: var(--text-secondary);
        }

        /* ── Date badge ── */
        .date-badge {
            display: inline-block;
            font-family: 'DM Mono', monospace;
            font-size: 0.78rem;
            color: var(--text-secondary);
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 5px;
            padding: 3px 9px;
            white-space: nowrap;
        }

        /* ── Actions column ── */
        .actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
        }

        .btn-edit {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 6px 13px;
            background: var(--accent-soft);
            color: var(--accent);
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 500;
            font-family: 'DM Sans', sans-serif;
            text-decoration: none;
            border: 1px solid #D6DFFA;
            transition: background 0.12s, border-color 0.12s;
            white-space: nowrap;
        }

        .btn-edit:hover {
            background: #E3EAFC;
            border-color: var(--accent);
        }

        .btn-edit svg {
            width: 13px;
            height: 13px;
        }

        .btn-delete {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 6px 13px;
            background: transparent;
            color: var(--danger);
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 500;
            font-family: 'DM Sans', sans-serif;
            border: 1px solid #F0C8C8;
            cursor: pointer;
            transition: background 0.12s, border-color 0.12s;
            white-space: nowrap;
        }

        .btn-delete:hover {
            background: var(--danger-hover);
            border-color: var(--danger);
        }

        .btn-delete svg {
            width: 13px;
            height: 13px;
        }

        /* ── Book count ── */
        .book-count {
            margin-top: 14px;
            text-align: right;
            font-size: 0.78rem;
            color: var(--text-meta);
        }

        /* ── Responsive ── */
        @media (max-width: 600px) {
            .col-date {
                display: none;
            }

            td,
            th {
                padding: 12px 14px;
            }
        }
    </style>
</head>

<body>
    <div class="page">

        {{-- ── Header ── --}}
        <div class="page-header">
            <div class="page-header-left">
                <h1>All Books</h1>
                <p>Manage your book collection</p>
            </div>
            <a href="{{ route('books.create') }}" class="btn-primary">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                Add New Book
            </a>
        </div>

        {{-- ── Table card ── --}}
        <div class="card">
            @if($books->isEmpty())
                <div class="empty-state">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.4">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                    <p>No books yet. Add your first one above.</p>
                </div>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>Book</th>
                            <th class="col-date">Published</th>
                            <th style="text-align:right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($books as $book)
                            <tr>
                                <td>
                                    <div class="book-title">{{ $book->title }}</div>
                                    <div class="book-author">{{ $book->author }}</div>
                                </td>
                                <td class="col-date">
                                    <span class="date-badge">{{ $book->published_date }}</span>
                                </td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('books.edit', $book->id) }}" class="btn-edit">
                                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M15.232 5.232l3.536 3.536M9 13l6.5-6.5a2 2 0 012.828 2.828L11.828 15.828a2 2 0 01-1.415.586H8v-2.414A2 2 0 018.586 12.5z" />
                                            </svg>
                                            Edit
                                        </a>
                                        <form action="{{ route('books.destroy', $book->id) }}" method="POST"
                                            onsubmit="return confirm('Delete \'{{ $book->title }}\'? This cannot be undone.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-delete">
                                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4h6v3M3 7h18" />
                                                </svg>
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        @if(!$books->isEmpty())
            <p class="book-count">{{ $books->count() }} {{ Str::plural('book', $books->count()) }} total</p>
        @endif

    </div>
</body>

</html>
