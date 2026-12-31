<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Laravel Logs') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow overflow-hidden sm:rounded-lg p-6 mb-4">
                <form method="GET" action="{{ route('exam-answer-logs.index') }}" class="flex flex-wrap gap-4">
                    <div class="flex-1 min-w-[200px]">
                        <input type="text" name="examinee" value="{{ $examinee }}"
                               placeholder="Exact examinee name..."
                               class="w-full px-4 py-2 border border-gray-300 rounded-md">
                    </div>
                    <div>
                        <input type="date" name="date" value="{{ $filterDate }}"
                               class="px-4 py-2 border border-gray-300 rounded-md"
                               aria-label="Filter by date">
                    </div>
                    <div>
                        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                            Search
                        </button>
                        <a href="{{ route('exam-answer-logs.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded ml-2">
                            Clear
                        </a>
                    </div>
                </form>
            </div>

            <div class="bg-white dark:bg-gray-800 shadow overflow-hidden sm:rounded-lg">
                <div class="px-4 py-3 border-b text-sm text-gray-600 dark:text-gray-300">
                    {{ $logs->total() }} log {{ $logs->total() === 1 ? 'line' : 'lines' }}
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full table-auto text-gray-900 dark:text-gray-100">
                        <thead>
                            <tr class="bg-gray-100 dark:bg-gray-800">
                                <th class="px-4 py-3 text-left">Log Line</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($logs as $line)
                                <tr class="border-t align-top hover:bg-gray-50 dark:hover:bg-gray-700">
                                    <td class="px-4 py-3 font-mono text-xs break-all">{{ $line }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="px-4 py-8 text-center text-gray-500">
                                        No log lines found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="px-4 py-3 border-t">
                    {{ $logs->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
