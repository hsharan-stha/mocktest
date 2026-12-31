<?php

namespace App\Http\Controllers;

use App\Models\ExamAttempt;
use Illuminate\Http\Request;

class ExamAttemptController extends Controller
{
    public function index(Request $request)
    {
        $query = ExamAttempt::with(['user', 'book', 'answers'])
            ->orderBy('created_at', 'desc');

        // Filter by book if provided
        if ($request->has('book_id') && $request->book_id) {
            $query->where('book_id', $request->book_id);
        }

        // Filter by user if provided
        if ($request->has('user_id') && $request->user_id) {
            $query->where('user_id', $request->user_id);
        }

        // Search by examinee name or email
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('examinee_name', 'like', "%{$search}%")
                  ->orWhere('examinee_email', 'like', "%{$search}%");
            });
        }

        $filterDate = now()->toDateString();
        if ($request->has('date')) {
            $requestedDate = (string) $request->input('date');
            if ($requestedDate === '') {
                $filterDate = '';
            } elseif (preg_match('/^\d{4}-\d{2}-\d{2}$/', $requestedDate)) {
                $filterDate = $requestedDate;
            }
        }

        if ($filterDate) {
            $query->whereDate('started_at', $filterDate);
        }

        $examAttempts = $query->paginate(20)->withQueryString();

        return view('exam-attempts.index', compact('examAttempts', 'filterDate'));
    }

    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1', 'max:20'],
            'ids.*' => ['required', 'integer', 'distinct', 'min:1'],
            'confirmed' => ['required', 'accepted'],
        ]);

        $deleted = ExamAttempt::whereKey($validated['ids'])->delete();

        return back()->with('success', "Deleted {$deleted} exam attempt(s) and all associated answers.");
    }

    public function destroy(Request $request, ExamAttempt $examAttempt)
    {
        abort_unless((int) $request->user()->role_id === 1, 403);
        $request->validate(['confirmed' => ['required', 'accepted']]);

        // The exam_answers foreign key cascades this deletion.
        $examAttempt->delete();

        return back()->with('success', "Exam attempt #{$examAttempt->id} and all its answers were deleted.");
    }

    public function show(ExamAttempt $examAttempt)
    {
        $examAttempt->load(['user', 'book', 'answers.page', 'answers.questionType', 'answers.subSection']);

        $answersByType = $examAttempt->answers
            ->sortBy(fn ($answer) => $answer->questionType?->order ?? PHP_INT_MAX)
            ->groupBy('question_type_id');

        $typeMarks = $answersByType->map(function ($answers) {
            $questionType = $answers->first()->questionType;
            $total = $answers->count();
            $correct = $answers->where('is_correct', true)->count();

            return [
                'name' => $questionType ? $questionType->type : 'Unknown Type',
                'correct' => $correct,
                'incorrect' => $total - $correct,
                'total' => $total,
                'percentage' => $total ? round(($correct / $total) * 100, 2) : 0,
            ];
        })->values();

        return view('exam-attempts.show', compact('examAttempt', 'answersByType', 'typeMarks'));
    }
}
