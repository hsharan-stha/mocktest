<x-app-layout>
    <x-slot name="header">
        <style>
            #attempt-header,
            #attempt-header *,
            #printable-result,
            #printable-result :not(rt, rt *, rp, sub, sup) {
                font-size: 20px !important;
                line-height: 1.5;
            }

            #printable-result .question-label {
                font-size: 24px !important;
            }

            @media print {
                @page {
                    margin: 12mm;
                }

                body * {
                    visibility: hidden !important;
                }

                #printable-result,
                #printable-result * {
                    visibility: visible !important;
                }

                #printable-result {
                    position: absolute;
                    top: 0;
                    left: 0;
                    width: 100%;
                    padding: 0 !important;
                    margin: 0 !important;
                }

                .no-print {
                    display: none !important;
                }

                #printable-result .shadow {
                    box-shadow: none !important;
                }

                #printable-result .print-avoid-break {
                    break-inside: avoid;
                    page-break-inside: avoid;
                }

                #printable-result img {
                    max-height: 100mm;
                }
            }
        </style>
        <div id="attempt-header" class="flex flex-wrap gap-2 justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Exam Attempt Details') }} #{{ $examAttempt->id }}
            </h2>
            <div class="flex gap-2 no-print">
                <button type="button" onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                    Print Result
                </button>
                <a href="{{ route('exam-attempts.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                    Back to List
                </a>
            </div>
        </div>
    </x-slot>

    <div id="printable-result" class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">Exam Result</h1>
                <p class="text-gray-600 dark:text-gray-400">
                    Attempt #{{ $examAttempt->id }} - {{ $examAttempt->book->name ?? 'N/A' }}
                </p>
            </div>

            <!-- Examinee Information -->
            <div class="print-avoid-break bg-white dark:bg-gray-800 shadow overflow-hidden sm:rounded-lg p-6 mb-6">
                <h3 class="text-lg font-bold mb-4 text-gray-900 dark:text-gray-100">Examinee Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Name:</label>
                        <p class="text-gray-900 dark:text-gray-100">{{ $examAttempt->examinee_name }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Email:</label>
                        <p class="text-gray-900 dark:text-gray-100">{{ $examAttempt->examinee_email }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Phone:</label>
                        <p class="text-gray-900 dark:text-gray-100">{{ $examAttempt->examinee_phone ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Book:</label>
                        <p class="text-gray-900 dark:text-gray-100">{{ $examAttempt->book->name ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Started At:</label>
                        <p class="text-gray-900 dark:text-gray-100">{{ $examAttempt->started_at ? $examAttempt->started_at->format('Y-m-d H:i:s') : 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Completed At:</label>
                        <p class="text-gray-900 dark:text-gray-100">{{ $examAttempt->completed_at ? $examAttempt->completed_at->format('Y-m-d H:i:s') : 'In Progress' }}</p>
                    </div>
                    @if($examAttempt->examinee_notes)
                    <div class="md:col-span-2">
                        <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Notes:</label>
                        <p class="text-gray-900 dark:text-gray-100">{{ $examAttempt->examinee_notes }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Exam Results Summary -->
            <div class="print-avoid-break bg-white dark:bg-gray-800 shadow overflow-hidden sm:rounded-lg p-6 mb-6">
                <h3 class="text-lg font-bold mb-4 text-gray-900 dark:text-gray-100">Exam Results</h3>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="bg-blue-50 dark:bg-blue-900 p-4 rounded">
                        <div class="text-sm text-gray-600 dark:text-gray-400">Total Questions</div>
                        <div class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $examAttempt->total_questions }}</div>
                    </div>
                    <div class="bg-green-50 dark:bg-green-900 p-4 rounded">
                        <div class="text-sm text-gray-600 dark:text-gray-400">Correct Answers</div>
                        <div class="text-2xl font-bold text-green-600 dark:text-green-400">{{ $examAttempt->correct_answers }}</div>
                    </div>
                    <div class="bg-red-50 dark:bg-red-900 p-4 rounded">
                        <div class="text-sm text-gray-600 dark:text-gray-400">Incorrect Answers</div>
                        <div class="text-2xl font-bold text-red-600 dark:text-red-400">{{ $examAttempt->incorrect_answers }}</div>
                    </div>
                    <div class="bg-yellow-50 dark:bg-yellow-900 p-4 rounded">
                        <div class="text-sm text-gray-600 dark:text-gray-400">Score Percentage</div>
                        <div class="text-2xl font-bold {{ $examAttempt->score_percentage >= 70 ? 'text-green-600 dark:text-green-400' : ($examAttempt->score_percentage >= 50 ? 'text-yellow-600 dark:text-yellow-400' : 'text-red-600 dark:text-red-400') }}">
                            {{ number_format($examAttempt->score_percentage, 2) }}%
                        </div>
                    </div>
                </div>
            </div>

            <!-- Marks by Question Type -->
            <div class="print-avoid-break bg-white dark:bg-gray-800 shadow overflow-hidden sm:rounded-lg p-6 mb-6">
                <h3 class="text-lg font-bold mb-4 text-gray-900 dark:text-gray-100">Marks by Question Type</h3>
                <div class="overflow-x-auto">
                    <table class="w-full table-auto text-gray-900 dark:text-gray-100">
                        <thead>
                            <tr class="bg-gray-100 dark:bg-gray-700">
                                <th class="px-4 py-3 text-left">Question Type</th>
                                <th class="px-4 py-3 text-center">Correct</th>
                                <th class="px-4 py-3 text-center">Incorrect</th>
                                <th class="px-4 py-3 text-center">Total</th>
                                <th class="px-4 py-3 text-center">Percent</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($typeMarks as $mark)
                                <tr class="border-t">
                                    <td class="px-4 py-3">{{ $mark['name'] }}</td>
                                    <td class="px-4 py-3 text-center font-bold text-green-600 dark:text-green-400">{{ $mark['correct'] }}</td>
                                    <td class="px-4 py-3 text-center font-bold text-red-600 dark:text-red-400">{{ $mark['incorrect'] }}</td>
                                    <td class="px-4 py-3 text-center">{{ $mark['total'] }}</td>
                                    <td class="px-4 py-3 text-center">{{ number_format($mark['percentage'], 2) }}%</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-6 text-center text-gray-500">No marks found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr class="border-t bg-gray-50 dark:bg-gray-700 font-bold">
                                <td class="px-4 py-3">Total</td>
                                <td class="px-4 py-3 text-center">{{ $examAttempt->correct_answers }}</td>
                                <td class="px-4 py-3 text-center">{{ $examAttempt->incorrect_answers }}</td>
                                <td class="px-4 py-3 text-center">{{ $examAttempt->total_questions }}</td>
                                <td class="px-4 py-3 text-center">{{ number_format($examAttempt->score_percentage, 2) }}%</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Answers by Question Type -->
            @foreach($answersByType as $typeId => $answers)
                @php
                    $questionType = $answers->first()->questionType;
                    $typeName = $questionType ? $questionType->type : 'Unknown Type';
                    $typeCorrect = $answers->where('is_correct', true)->count();
                    $typeTotal = $answers->count();
                @endphp
                <div class="no-print bg-white dark:bg-gray-800 shadow overflow-hidden sm:rounded-lg p-6 mb-6">
                    <h3 class="text-lg font-bold mb-4 text-gray-900 dark:text-gray-100">
                        {{ $typeName }} 
                        <span class="text-sm font-normal text-gray-500">
                            ({{ $typeCorrect }}/{{ $typeTotal }} correct)
                        </span>
                    </h3>
                    
                    <div class="space-y-4">
                        @foreach($answers as $answer)
                        <div class="print-avoid-break border rounded-lg p-4 {{ $answer->is_correct ? 'bg-green-50 dark:bg-green-900 border-green-200' : 'bg-red-50 dark:bg-red-900 border-red-200' }}">
                            <div class="flex justify-between items-start mb-2">
                                <div class="question-label font-bold text-gray-900 dark:text-gray-100">
                                    Question #{{ $answer->question_number }}
                                </div>
                                <div class="text-sm">
                                    @if($answer->is_correct)
                                        <span class="bg-green-500 text-white px-2 py-1 rounded">Correct</span>
                                    @else
                                        <span class="bg-red-500 text-white px-2 py-1 rounded">Incorrect</span>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <div class="question-label text-gray-600 dark:text-gray-400 mb-1">Question:</div>
                                <div class="text-gray-900 dark:text-gray-100">
                                    @if(filled($answer->page?->question))
                                        {!! $answer->page->question !!}
                                    @else
                                        {{ $answer->question_text }}
                                    @endif
                                </div>
                            </div>
                            
                            @if($answer->page && $answer->page->page_image)
                                <div class="mb-3 text-center">
                                    <img src="{{ asset($answer->page->page_image) }}" alt="Question image" class="max-w-full max-h-80 mx-auto border border-gray-300 dark:border-gray-600 rounded">
                                </div>
                            @endif
                            
                            @if($answer->page?->page_html)
                                <audio controls preload="none" class="no-print mb-3 w-full"
                                       aria-label="Question {{ $answer->question_number }} audio"
                                       src="{{ asset($answer->page->page_html) }}"></audio>
                            @endif

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <div class="question-label font-medium text-gray-600 dark:text-gray-400 mb-2">Options:</div>
                                    <div class="space-y-1">
                                        @if($answer->option1)
                                            <div class="text-sm {{ $answer->correct_answer == '1' ? 'font-bold text-green-600 dark:text-green-400' : '' }}">
                                                A. {!! $answer->option1 !!}
                                                @if($answer->correct_answer == '1')
                                                    ✓
                                                @elseif($answer->selected_answer == '1')
                                                    <span class="font-bold text-red-600 dark:text-red-400" role="img" aria-label="Incorrect selection">✗</span>
                                                @endif
                                            </div>
                                        @endif
                                        @if($answer->option2)
                                            <div class="text-sm {{ $answer->correct_answer == '2' ? 'font-bold text-green-600 dark:text-green-400' : '' }}">
                                                B. {!! $answer->option2 !!}
                                                @if($answer->correct_answer == '2')
                                                    ✓
                                                @elseif($answer->selected_answer == '2')
                                                    <span class="font-bold text-red-600 dark:text-red-400" role="img" aria-label="Incorrect selection">✗</span>
                                                @endif
                                            </div>
                                        @endif
                                        @if($answer->option3)
                                            <div class="text-sm {{ $answer->correct_answer == '3' ? 'font-bold text-green-600 dark:text-green-400' : '' }}">
                                                C. {!! $answer->option3 !!}
                                                @if($answer->correct_answer == '3')
                                                    ✓
                                                @elseif($answer->selected_answer == '3')
                                                    <span class="font-bold text-red-600 dark:text-red-400" role="img" aria-label="Incorrect selection">✗</span>
                                                @endif
                                            </div>
                                        @endif
                                        @if($answer->option4)
                                            <div class="text-sm {{ $answer->correct_answer == '4' ? 'font-bold text-green-600 dark:text-green-400' : '' }}">
                                                D. {!! $answer->option4 !!}
                                                @if($answer->correct_answer == '4')
                                                    ✓
                                                @elseif($answer->selected_answer == '4')
                                                    <span class="font-bold text-red-600 dark:text-red-400" role="img" aria-label="Incorrect selection">✗</span>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div>
                                    <div class="text-sm font-medium text-gray-600 dark:text-gray-400 mb-2">Answer:</div>
                                    <div class="space-y-2">
                                        <div>
                                            <span class="text-sm text-gray-600 dark:text-gray-400">Selected:</span>
                                            <span class="ml-2 font-bold {{ $answer->is_correct ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">
                                                {{ $answer->selected_answer ? chr(64 + (int)$answer->selected_answer) . ' (' . $answer->selected_answer . ')' : 'Not Answered' }}
                                            </span>
                                        </div>
                                        <div>
                                            <span class="text-sm text-gray-600 dark:text-gray-400">Correct:</span>
                                            <span class="ml-2 font-bold text-green-600 dark:text-green-400">
                                                {{ chr(64 + (int)$answer->correct_answer) }} ({{ $answer->correct_answer }})
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
