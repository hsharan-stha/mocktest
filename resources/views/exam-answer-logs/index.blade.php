<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Laravel Logs') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow overflow-hidden sm:rounded-lg">
                <div class="px-4 py-3 border-b text-sm text-gray-600 dark:text-gray-300">
                    {{ $logs->total() }} log {{ $logs->total() === 1 ? 'line' : 'lines' }}
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full table-auto text-gray-900 dark:text-gray-100">
                        <thead>
                            <tr class="bg-gray-100 dark:bg-gray-800">
                                <th class="px-4 py-3 text-left">#</th>
                                <th class="px-4 py-3 text-left">Time</th>
                                <th class="px-4 py-3 text-left">Name</th>
                                <th class="px-4 py-3 text-left">Examinee Name</th>
                                <th class="px-4 py-3 text-left">Selected Answer</th>
                                <th class="px-4 py-3 text-left">Question</th>
                                <th class="px-4 py-3 text-left">Log Line</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($logs as $log)
                                <tr class="border-t align-top hover:bg-gray-50 dark:hover:bg-gray-700">
                                    <td class="px-4 py-3 whitespace-nowrap">{{ $log['number'] }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap">{{ $log['parsed']['time'] ?: 'N/A' }}</td>
                                    <td class="px-4 py-3">{{ $log['parsed']['name'] ?: 'N/A' }}</td>
                                    <td class="px-4 py-3">{{ $log['parsed']['examinee_name'] ?: 'N/A' }}</td>
                                    <td class="px-4 py-3">{{ $log['parsed']['selected_answer'] ?: 'N/A' }}</td>
                                    <td class="px-4 py-3">{{ $log['parsed']['question'] ?: 'N/A' }}</td>
                                    <td class="px-4 py-3 font-mono text-xs break-all">{{ $log['line'] }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-8 text-center text-gray-500">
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
