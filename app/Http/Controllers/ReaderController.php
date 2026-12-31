<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\PurchaseDetail;
use App\Models\QuestionType;
use App\Models\QuestionTypeSubSection;
use App\Models\Book;
use App\Models\ExamAttempt;
use App\Models\ExamAnswer;
use DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;


class ReaderController extends Controller
{

public function index(Request $request, $book_id)
{
    $userId = Auth::id();
    $book = Book::with('category')->findOrFail($book_id);

    // Check access before loading questions, but defer the decrement until the
    // book is confirmed to have readable pages.
    $purchaseDetails = PurchaseDetail::query()
        ->where('book_id', $book_id)
        ->where('user_id', $userId)
        ->whereHas('purchase', fn($q) => $q->where('is_paid', true));

    if (!$purchaseDetails->where('quantity', '>', 0)->exists()) {
        abort(403, 'Access denied. Your reading quota is finished or payment not found.');
    }

    $paidDetails = PurchaseDetail::query()
        ->where('book_id', $book_id)
        ->where('user_id', $userId)
        ->whereHas('purchase', fn($q) => $q->where('is_paid', true));
    $originalQuantity = (int) $paidDetails->sum(DB::raw('COALESCE(original_quantity, quantity)'));
    $remainingQuantity = (int) $paidDetails->sum('quantity');
    $attemptIndex = max(0, $originalQuantity - $remainingQuantity);

    // --- Fetch questions grouped by question type ---
    $questionTypes = QuestionType::with('category')->orderBy('order')->get();
    
    $questionsByType = [];
    $allPages = [];
    $questionIndex = 0;
    
    foreach ($questionTypes as $type) {
        // Get all sub-sections for this question type
        $subSections = QuestionTypeSubSection::where('question_type_id', $type->id)
            ->orderBy('order')
            ->get();
        
        // Process pages grouped by sub-section
        $allShuffledPages = [];
        
        // If there are sub-sections, use sub-section counts
        if ($subSections->isNotEmpty()) {
            // Process pages with sub-sections - limit to sub-section count
            foreach ($subSections as $subSection) {
                // Each sub-section is one page and contains only this sub-section's count.
                $query = Page::where('book_id', $book_id)
                    ->where('type_id', $type->id)
                    ->where('sub_section_id', $subSection->id);
                $this->applyQuestionOrder($query, $type);

                $subSectionPages = $this->selectSectionPages(
                    $query->get(),
                    $type,
                    $subSection,
                    $attemptIndex,
                    ($book->category?->name ?? '') . ' ' . $book->name
                );
                
                if ($subSectionPages->isNotEmpty()) {
                    // Use the limited questions directly (one page per sub-section)
                    $shuffledPages = $this->shufflePageOptions(
                        $subSectionPages->all(),
                        $type,
                        $questionIndex
                    );
                    $allShuffledPages[] = [
                        'sub_section' => $subSection,
                        'pages' => $shuffledPages,
                    ];
                    $allPages = array_merge($allPages, $shuffledPages);
                }
            }
            
            // Treat pages with no section, or a section not configured for this
            // question type, as unsectioned so they are not silently omitted.
            $configuredSubSectionIds = $subSections->pluck('id');
            $unsectionedQuery = Page::where('book_id', $book_id)
                ->where('type_id', $type->id)
                ->where(function ($query) use ($configuredSubSectionIds) {
                    $query->whereNull('sub_section_id')
                        ->orWhereNotIn('sub_section_id', $configuredSubSectionIds);
                });
            $this->applyQuestionOrder($unsectionedQuery, $type);
            $pagesWithoutSubSection = $unsectionedQuery->get();
            
            if ($pagesWithoutSubSection->isNotEmpty()) {
                if ($this->isListeningType($type)) {
                    $selectedPages = $this->selectQuestionBatch(
                        $pagesWithoutSubSection,
                        (int) ($type->count ?? 0),
                        $attemptIndex,
                        true
                    );
                    $preparedPages = $this->shufflePageOptions($selectedPages->all(), $type, $questionIndex);
                    $allShuffledPages[] = [
                        'sub_section' => null,
                        'pages' => $preparedPages,
                    ];
                    $allPages = array_merge($allPages, $preparedPages);
                } else {
                    // Chunk by question type count
                    $chunkSize = ($type->count ?? 0) > 0 ? $type->count : count($pagesWithoutSubSection);
                    $chunks = $pagesWithoutSubSection->chunk($chunkSize);
                    
                    foreach ($chunks as $chunk) {
                        $shuffledPages = $this->shufflePageOptions($chunk->all(), $type, $questionIndex);
                        $allShuffledPages[] = [
                            'sub_section' => null,
                            'pages' => $shuffledPages,
                        ];
                        $allPages = array_merge($allPages, $shuffledPages);
                    }
                }
            }
        } else {
            // No sub-sections - use question type count as primary
            // For SSW: Limit to question type count, don't chunk
            $query = Page::where('book_id', $book_id)
                ->where('type_id', $type->id);
            $this->applyQuestionOrder($query, $type);

            $typePages = $this->selectQuestionBatch(
                $query->get(),
                (int) ($type->count ?? 0),
                $attemptIndex,
                $this->isListeningType($type)
            );
            
            if ($typePages->isNotEmpty()) {
                // For SSW: Don't chunk, just use the limited questions directly
                $shuffledPages = $this->shufflePageOptions(
                    $typePages->all(),
                    $type,
                    $questionIndex
                );
                $allShuffledPages[] = [
                    'sub_section' => null,
                    'pages' => $shuffledPages,
                ];
                $allPages = array_merge($allPages, $shuffledPages);
            }
        }
        
        if (!empty($allShuffledPages)) {
            $questionsByType[] = [
                'type' => $type,
                'sub_sections' => $allShuffledPages,
                'pages' => collect($allShuffledPages)->pluck('pages')->flatten(),
            ];
        }
    }
    
    if (empty($allPages)) {
        abort(404, 'No pages found for this book.');
    }

    // Keep the quota update atomic and guarded against concurrent requests.
    $updated = PurchaseDetail::query()
        ->where('book_id', $book_id)
        ->where('user_id', $userId)
        ->whereHas('purchase', fn($q) => $q->where('is_paid', true))
        ->where('quantity', '>', 0)
        ->decrement('quantity', 1);

    if ($updated === 0) {
        abort(403, 'Access denied. Your reading quota is finished or payment not found.');
    }

    $remaining = PurchaseDetail::query()
        ->where('book_id', $book_id)
        ->where('user_id', $userId)
        ->whereHas('purchase', fn($q) => $q->where('is_paid', true))
        ->value('quantity');
    
    // Convert to collection for compatibility
    $pages = collect($allPages);

    // --- Load/merge persisted reader session (DB-backed) ---
    $sessionKey = "session_{$userId}_{$book_id}";
    // If your table is actually named `reader-sessions`, keep it. Otherwise prefer `reader_sessions`.
    $record = DB::table('reader-sessions')
        ->where('session_key', $sessionKey)
        ->first();

    $sessionData = [
        'bookId'      => $book_id,
        'currentPage' => 1,
        'bookmarks'   => [],
    ];

    if ($record) {
        $decoded = json_decode($record->session_data, true);
        if (is_array($decoded)) {
            $sessionData = array_merge($sessionData, $decoded);
        }
    }

    return view('reader-nat', compact('pages', 'book_id', 'sessionData', 'remaining', 'questionsByType'));
}

    public function saveSession(Request $request)
    {
        $request->validate([
            'bookId' => 'required|integer',
            'currentPage' => 'required|integer',
            'bookmarks' => 'nullable|array',
        ]);

        $userId = Auth::id();
        $bookId = $request->bookId;

        $sessionKey = "session_{$userId}_{$bookId}";

        $sessionData = [
            'bookId' => $bookId,
            'currentPage' => $request->currentPage,
            'bookmarks' => $request->bookmarks ?? [],
        ];

        DB::table('reader-sessions')->updateOrInsert(
            ['session_key' => $sessionKey],
            ['session_data' => json_encode($sessionData)]
        );

        return response()->json([
            'message' => 'Session saved successfully',
        ]);
    }

    private function isListeningType($type): bool
    {
        $haystack = strtolower(trim(($type->type ?? '') . ' ' . ($type->typecode ?? '')));

        return str_contains($haystack, 'listen');
    }

    private function applyQuestionOrder($query, $type)
    {
        if ($this->isListeningType($type)) {
            $query->orderBy('pageno')->orderBy('id');
            return $query;
        }

        $query->inRandomOrder();

        return $query;
    }

    private function selectSectionPages($pages, $type, $section, int $attemptIndex, string $bookLabel = '')
    {
        $limit = (int) ($section->count ?? 0);
        $name = ($type->type ?? '') . ' ' . ($type->typecode ?? '');
        $sectionName = mb_convert_kana($section->name ?? '', 'n', 'UTF-8');
        if (preg_match('/read(?:ing)?(?:\b|_|q[45])/i', $name)
            && preg_match('/^\s*(?:もんだい|問題|mondai)\s*0*([3456])\s*$/iu', $sectionName, $mondai)) {
            $labels = $name . ' ' . ($type->category->name ?? '') . ' ' . $bookLabel;
            preg_match('/q[\s_-]*([45])(?!\d)/i', $labels, $level);
            $isQ4 = ($level[1] ?? null) === '4';
            if (!$isQ4 && $mondai[1] === '6') {
                return $this->selectQuestionBatch($pages, $limit, $attemptIndex, false);
            }
            $allowed = match ((int) $mondai[1]) {
                3 => $isQ4 ? range(18, 21) : range(14, 17),
                4 => $isQ4 ? range(22, 24) : [18, 19],
                5 => $isQ4 ? range(25, 27) : [20, 21],
                6 => [28, 29],
            };
            // The query already randomized the rows, so the first variant per number wins.
            $slots = [];
            $hasMarkers = false;
            $marker = '/\[\s*Q?\s*([1-9][0-9]*)\s*\]/i';
            foreach ($pages as $page) {
                if (!preg_match($marker, (string) $page->question, $match)) {
                    continue;
                }
                $hasMarkers = true;
                $number = (int) $match[1];
                if (!in_array($number, $allowed, true) || isset($slots[$number])) {
                    continue;
                }
                $variant = clone $page;
                $variant->reading_number = $number;
                $slots[$number] = $variant;
            }
            if ($hasMarkers) {
                ksort($slots, SORT_NUMERIC);
                return collect(array_slice($slots, 0, $isQ4 || $limit <= 0 ? null : $limit));
            }
        }

        return $this->selectQuestionBatch($pages, $limit, $attemptIndex, $this->isListeningType($type));
    }

    private function selectQuestionBatch($pages, int $limit, int $attemptIndex, bool $sequential)
    {
        $pages = collect($pages)->values();

        if (!$sequential) {
            return $limit > 0 ? $pages->take($limit)->values() : $pages;
        }

        // Each batch belongs to one mondai. Only variants of the same
        // written number can compete for that position.
        $slots = [];
        $unnumbered = [];
        foreach ($pages as $page) {
            $text = html_entity_decode(strip_tags((string) $page->question), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $text = mb_convert_kana($text, 'n', 'UTF-8');
            if (preg_match('/^[\s\p{Z}\p{Cf}]*([0-9]+)[\s\p{Z}\p{Cf}]*(?:ばん|番)/u', $text, $match)
                && (int) $match[1] > 0) {
                $slots[(int) $match[1]][] = $page;
            } else {
                $unnumbered[] = $page;
            }
        }

        if ($slots) {
            $next = 1;
            foreach ($unnumbered as $page) {
                while (isset($slots[$next])) {
                    $next++;
                }
                $slots[$next++] = [$page];
            }

            ksort($slots, SORT_NUMERIC);
            $selected = [];
            foreach ($slots as $number => $variants) {
                if ($limit > 0 && $number > $limit) {
                    break;
                }
                $page = clone $variants[array_rand($variants)];
                $page->listening_number = $number;
                $selected[] = $page;
            }
            return collect($selected);
        }

        if ($limit <= 0 || $pages->isEmpty()) {
            return $pages;
        }

        $offset = ($attemptIndex * $limit) % $pages->count();

        return $pages->slice($offset, $limit)->values();
    }

    private function shufflePageOptions($pages, $type, &$questionIndex)
    {
        return collect($pages)->map(function ($page) use (&$questionIndex, $type) {
            $options = [];
            for ($number = 1; $number <= 4; $number++) {
                $text = trim($page->{'option'.$number} ?? '');
                if ($text !== '') {
                    $options[] = ['text' => $text, 'original' => $number];
                }
            }

            shuffle($options);
            
            // Find the new position of the correct answer
            $newCorrectAnswer = null;
            foreach ($options as $index => $option) {
                if ($option['original'] == $page->correct_answer) {
                    $newCorrectAnswer = $index + 1;
                    break;
                }
            }
            
            // Create a new object with shuffled options
            $shuffledPage = clone $page;
            $shuffledPage->shuffled_option1 = $options[0]['text'] ?? '';
            $shuffledPage->shuffled_option2 = $options[1]['text'] ?? '';
            $shuffledPage->shuffled_option3 = $options[2]['text'] ?? '';
            $shuffledPage->shuffled_option4 = $options[3]['text'] ?? '';
            $shuffledPage->shuffled_correct_answer = $newCorrectAnswer ?? $page->correct_answer;
            $shuffledPage->question_index = $questionIndex++;
            $shuffledPage->question_type_name = $type->type;
            
            return $shuffledPage;
        })->all();
    }

    public function startExam(Request $request)
    {
        $request->validate([
            'examinee_name' => 'required|string|max:255',
            'examinee_email' => 'required|email|max:255',
            'examinee_phone' => 'nullable|string|max:255',
            'examinee_notes' => 'nullable|string',
            'book_id' => 'required|exists:books,id',
        ]);

        $examAttempt = ExamAttempt::create([
            'user_id' => Auth::id(),
            'book_id' => $request->book_id,
            'examinee_name' => $request->examinee_name,
            'examinee_email' => $request->examinee_email,
            'examinee_phone' => $request->examinee_phone,
            'examinee_notes' => $request->examinee_notes,
            'started_at' => now(),
        ]);

        $this->writeExamAnswerLog([
            'event' => 'exam_started',
            'name' => Auth::user()->name,
            'examinee_name' => $examAttempt->examinee_name,
            'selected_answer' => '-',
            'question_number' => '-',
            'exam_attempt_id' => $examAttempt->id,
            'time' => now()->format('Y-m-d H:i:s'),
        ]);

        return response()->json([
            'success' => true,
            'exam_attempt_id' => $examAttempt->id,
        ]);
    }

    public function logAnswer(Request $request)
    {
        $validated = $request->validate([
            'exam_attempt_id' => 'required|exists:exam_attempts,id',
            'question_number' => 'nullable|integer',
            'page_id' => 'nullable|integer',
            'selected_answer' => 'required|string|max:50',
            'selected_answer_text' => 'nullable|string|max:500',
        ]);

        $examAttempt = ExamAttempt::where('id', $validated['exam_attempt_id'])
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $selectedAnswer = trim($validated['selected_answer']);
        $selectedText = trim(preg_replace('/\s+/', ' ', strip_tags((string) ($validated['selected_answer_text'] ?? ''))));
        if ($selectedText !== '') {
            $selectedAnswer .= ' (' . $selectedText . ')';
        }

        $this->writeExamAnswerLog([
            'event' => 'answer_selected',
            'name' => Auth::user()->name,
            'examinee_name' => $examAttempt->examinee_name,
            'selected_answer' => $selectedAnswer,
            'question_number' => $validated['question_number'] ?? '-',
            'page_id' => $validated['page_id'] ?? '-',
            'exam_attempt_id' => $examAttempt->id,
            'time' => now()->format('Y-m-d H:i:s'),
        ]);

        return response()->json(['success' => true]);
    }

    private function writeExamAnswerLog(array $context): void
    {
        $line = sprintf(
            'name=%s | examinee=%s | selected_answer=%s | question=%s | time=%s | attempt=%s | event=%s',
            $this->logValue($context['name'] ?? ''),
            $this->logValue($context['examinee_name'] ?? ''),
            $this->logValue($context['selected_answer'] ?? ''),
            $this->logValue($context['question_number'] ?? ''),
            $this->logValue($context['time'] ?? now()->format('Y-m-d H:i:s')),
            $this->logValue($context['exam_attempt_id'] ?? ''),
            $this->logValue($context['event'] ?? 'answer_selected')
        );

        Log::info($line, $context);
        Log::channel('exam_answers')->info($line, $context);
    }

    private function logValue($value): string
    {
        return trim(str_replace(["\r", "\n", '|'], [' ', ' ', '/'], (string) $value));
    }

    public function submitExam(Request $request)
    {
        $request->validate([
            'exam_attempt_id' => 'required|exists:exam_attempts,id',
            'answers' => 'required|array',
            'total_questions' => 'required|integer',
            'correct_answers' => 'required|integer',
            'incorrect_answers' => 'required|integer',
            'score_percentage' => 'required|numeric',
            'time_spent_by_type' => 'nullable|array',
        ]);

        $examAttempt = ExamAttempt::where('id', $request->exam_attempt_id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        // Update exam attempt with results
        $examAttempt->update([
            'completed_at' => now(),
            'total_questions' => $request->total_questions,
            'correct_answers' => $request->correct_answers,
            'incorrect_answers' => $request->incorrect_answers,
            'score_percentage' => $request->score_percentage,
            'time_spent_by_type' => $request->time_spent_by_type,
        ]);

        // Save all answers
        foreach ($request->answers as $answerData) {
            // Recalculate is_correct on backend to ensure accuracy (handle integer/string comparison)
            $selectedAnswer = $answerData['selected_answer'] ? (string)$answerData['selected_answer'] : null;
            $correctAnswer = (string)$answerData['correct_answer'];
            $isCorrect = $selectedAnswer && $selectedAnswer === $correctAnswer;
            
            ExamAnswer::create([
                'exam_attempt_id' => $examAttempt->id,
                'page_id' => $answerData['page_id'],
                'question_type_id' => $answerData['question_type_id'] ?? null,
                'sub_section_id' => $answerData['sub_section_id'] ?? null,
                'question_text' => $answerData['question_text'],
                'selected_answer' => $selectedAnswer,
                'correct_answer' => $correctAnswer,
                'is_correct' => $isCorrect,
                'option1' => $answerData['option1'] ?? null,
                'option2' => $answerData['option2'] ?? null,
                'option3' => $answerData['option3'] ?? null,
                'option4' => $answerData['option4'] ?? null,
                'question_number' => $answerData['question_number'] ?? null,
            ]);

            $this->writeExamAnswerLog([
                'event' => 'exam_submitted',
                'name' => Auth::user()->name,
                'examinee_name' => $examAttempt->examinee_name,
                'selected_answer' => $selectedAnswer ?: '-',
                'question_number' => $answerData['question_number'] ?? '-',
                'exam_attempt_id' => $examAttempt->id,
                'time' => now()->format('Y-m-d H:i:s'),
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Exam submitted successfully',
        ]);
    }
}
