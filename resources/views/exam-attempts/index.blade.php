<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Exam Attempts') }}
        </h2>
    </x-slot>

    <style>
        .attempt-actions { display:flex; align-items:center; justify-content:center; gap:8px }
        .attempt-action { display:inline-flex; align-items:center; justify-content:center; gap:6px; padding:8px 12px; border:1px solid #c7d2fe; border-radius:8px; background:#eef2ff; color:#3730a3; line-height:20px; font-size:14px; font-weight:600; white-space:nowrap; cursor:pointer }
        .attempt-action:hover { background:#e0e7ff }
        .attempt-action:focus-visible { outline:3px solid #818cf8; outline-offset:2px }
        .attempt-action svg { width:17px; height:17px }
        .attempt-view { background:#1d4ed8; border-color:#1d4ed8; color:white; padding:9px 17px; font-weight:700; box-shadow:0 2px 4px #1d4ed833 }
        .attempt-view:hover { background:#1e40af; border-color:#1e40af }
        .attempt-danger { background:transparent; border-color:transparent; color:inherit; padding:8px; font-weight:500; opacity:.75 }
        .attempt-danger:hover, .attempt-danger:focus-visible { background:#fff1f2; color:#be123c; opacity:1 }
        #attempt-confirm .attempt-danger { background:#be123c; color:white; border-color:#be123c; opacity:1 }
        #attempt-confirm { margin:auto; width:min(420px,92vw); padding:24px; border:0; border-radius:16px; color:#172033; background:white; box-shadow:0 20px 60px #0003 }
        #attempt-confirm::backdrop { background:rgba(15,23,42,.58) }
        #attempt-confirm h3 { font-weight:700; font-size:19px }
        #attempt-confirm p { margin:10px 0 22px; color:#475569 }
        #attempt-confirm .attempt-actions { justify-content:flex-end }
    </style>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 text-green-600 font-medium">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Search and Filter Form -->
            <div class="bg-white dark:bg-gray-800 shadow overflow-hidden sm:rounded-lg p-6 mb-4">
                <form method="GET" action="{{ route('exam-attempts.index') }}" class="flex flex-wrap gap-4">
                    <div class="flex-1 min-w-[200px]">
                        <input type="text" name="search" value="{{ request('search') }}" 
                               placeholder="Search by name or email..." 
                               class="w-full px-4 py-2 border border-gray-300 rounded-md">
                    </div>
                    <div>
                        <select name="book_id" class="px-4 py-2 border border-gray-300 rounded-md">
                            <option value="">All Books</option>
                            @foreach(\App\Models\Book::all() as $book)
                                <option value="{{ $book->id }}" {{ request('book_id') == $book->id ? 'selected' : '' }}>
                                    {{ $book->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <input type="date" name="date" value="{{ $filterDate }}"
                               class="px-4 py-2 border border-gray-300 rounded-md"
                               aria-label="Filter by date">
                    </div>
                    <div>
                        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                            Filter
                        </button>
                        <a href="{{ route('exam-attempts.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded ml-2">
                            Clear
                        </a>
                    </div>
                </form>
            </div>

            <div class="bg-white dark:bg-gray-800 shadow overflow-hidden sm:rounded-lg">
                @php($canDelete = (int) auth()->user()->role_id === 1)
                @if ($canDelete && $examAttempts->isNotEmpty())
                    <form id="bulk-delete" method="POST" action="{{ route('exam-attempts.bulk-destroy') }}" class="p-4">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="confirmed" value="">
                        <button type="submit" disabled class="bg-red-600 text-white rounded px-4 py-2 disabled:opacity-50">
                            Delete selected (<span id="selected-count">0</span>)
                        </button>
                        @if ($errors->any())
                            <p class="text-red-600">{{ $errors->first() }}</p>
                        @endif
                    </form>
                @endif
                <div class="overflow-x-auto">
                    <table class="w-full table-auto text-gray-900 dark:text-gray-100">
                        <thead>
                            <tr class="bg-gray-100 dark:bg-gray-800">
                                @if ($canDelete && $examAttempts->isNotEmpty())
                                    <th class="px-4 py-3">
                                        <input type="checkbox" id="select-page" aria-label="Select all attempts on this page">
                                    </th>
                                @endif
                                <th class="px-4 py-3 text-left">ID</th>
                                <th class="px-4 py-3 text-left">Examinee Name</th>
                                <th class="px-4 py-3 text-left">Email</th>
                                <th class="px-4 py-3 text-left">Book</th>
                                <th class="px-4 py-3 text-center">Score</th>
                                <th class="px-4 py-3 text-center">Correct/Total</th>
                                <th class="px-4 py-3 text-left">Started At</th>
                                <th class="px-4 py-3 text-left">Completed At</th>
                                <th class="px-4 py-3 text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($examAttempts as $attempt)
                            <tr class="border-t hover:bg-gray-50 dark:hover:bg-gray-700">
                                @if ($canDelete)
                                    <td class="px-4 py-3 text-center">
                                        <input type="checkbox" form="bulk-delete" name="ids[]" value="{{ $attempt->id }}"
                                               aria-label="Select attempt #{{ $attempt->id }}">
                                    </td>
                                @endif
                                <td class="px-4 py-3">#{{ $attempt->id }}</td>
                                <td class="px-4 py-3">{{ $attempt->examinee_name }}</td>
                                <td class="px-4 py-3">{{ $attempt->examinee_email }}</td>
                                <td class="px-4 py-3">{{ $attempt->book->name ?? 'N/A' }}</td>
                                <td class="px-4 py-3 text-center">
                                    <span class="font-bold {{ $attempt->score_percentage >= 70 ? 'text-green-600' : ($attempt->score_percentage >= 50 ? 'text-yellow-600' : 'text-red-600') }}">
                                        {{ number_format($attempt->score_percentage, 2) }}%
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    {{ $attempt->correct_answers }}/{{ $attempt->total_questions }}
                                </td>
                                <td class="px-4 py-3">{{ $attempt->started_at ? $attempt->started_at->format('Y-m-d H:i') : 'N/A' }}</td>
                                <td class="px-4 py-3">{{ $attempt->completed_at ? $attempt->completed_at->format('Y-m-d H:i') : 'In Progress' }}</td>
                                <td class="px-4 py-3 text-center">
                                    <div class="attempt-actions">
                                    <a href="{{ route('exam-attempts.show', $attempt) }}" class="attempt-action attempt-view" aria-label="View attempt #{{ $attempt->id }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        View
                                    </a>
                                    @if ($canDelete)
                                        <button type="button" class="attempt-action attempt-danger" data-attempt="{{ $attempt->id }}"
                                                data-url="{{ route('exam-attempts.destroy', $attempt) }}" aria-label="Delete attempt #{{ $attempt->id }}" aria-haspopup="dialog">
                                            <svg aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M3 6h18M9 6V3h6v3M5 6l1 15h12l1-15M10 10v7m4-7v7"/>
                                            </svg>
                                            Delete
                                        </button>
                                    @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="px-4 py-8 text-center text-gray-500">
                                    No exam attempts found.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <div class="px-4 py-3 border-t">
                    {{ $examAttempts->links() }}
                </div>
            </div>
        </div>
    </div>
    @if ($canDelete && $examAttempts->isNotEmpty())
        <dialog id="attempt-confirm" aria-labelledby="attempt-title" aria-describedby="attempt-warning">
            <h3 id="attempt-title">Delete attempt #<span id="attempt-number"></span>?</h3>
            <p id="attempt-warning">This will permanently delete the attempt, its score, and all saved answers. You cannot undo this.</p>
            <form method="POST" class="attempt-actions">
                @csrf
                @method('DELETE')
                <button type="button" class="attempt-action" autofocus>Cancel</button>
                <button type="submit" class="attempt-action attempt-danger" name="confirmed" value="1">Delete permanently</button>
            </form>
        </dialog>
        <script>
            (() => {
                const dialog = document.getElementById('attempt-confirm');
                dialog.querySelector('button[type="button"]').addEventListener('click', () => dialog.close());
                document.querySelectorAll('button[data-attempt]').forEach(button => {
                    button.addEventListener('click', () => {
                        dialog.querySelector('form').action = button.dataset.url;
                        document.getElementById('attempt-number').textContent = button.dataset.attempt;
                        dialog.showModal();
                    });
                });
                const form = document.getElementById('bulk-delete');
                const all = document.getElementById('select-page');
                const rows = [...document.querySelectorAll('input[form="bulk-delete"]')];
                function updateSelection() {
                    const count = rows.filter(row => row.checked).length;
                    all.checked = count === rows.length;
                    all.indeterminate = count > 0 && !all.checked;
                    form.querySelector('button').disabled = count === 0;
                    document.getElementById('selected-count').textContent = count;
                    return count;
                }
                all.addEventListener('change', () => {
                    rows.forEach(row => row.checked = all.checked);
                    updateSelection();
                });
                rows.forEach(row => row.addEventListener('change', updateSelection));
                window.addEventListener('pageshow', updateSelection);
                updateSelection();
                form.addEventListener('submit', event => {
                    const count = updateSelection();
                    form.elements.confirmed.value = '';
                    if (!count || !confirm(`Permanently delete ${count} selected exam attempt(s) and all their answers? This cannot be undone.`)) {
                        event.preventDefault();
                        return;
                    }
                    form.elements.confirmed.value = '1';
                });
            })();
        </script>
    @endif
</x-app-layout>
