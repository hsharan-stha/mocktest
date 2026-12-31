<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\File;

class ExamAnswerLogController extends Controller
{
    public function index(Request $request)
    {
        $path = storage_path('logs/laravel.log');
        $lines = [];

        if (File::exists($path)) {
            $contents = File::get($path);
            $lines = preg_split("/\r\n|\n|\r/", $contents) ?: [];
            $lines = array_values(array_filter($lines, fn ($line) => trim($line) !== ''));
            $lines = array_reverse($lines);
        }

        $examinee = trim((string) $request->input('examinee', ''));
        $filterDate = '';
        $requestedDate = (string) $request->input('date', '');
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $requestedDate)) {
            $filterDate = $requestedDate;
        }

        if ($examinee !== '' || $filterDate !== '') {
            $lines = array_values(array_filter($lines, function ($line) use ($examinee, $filterDate) {
                if ($filterDate !== '' && $this->lineDate($line) !== $filterDate) {
                    return false;
                }
                if ($examinee !== '' && !$this->lineMatchesExaminee($line, $examinee)) {
                    return false;
                }
                return true;
            }));
        }

        $perPage = 50;
        $page = max(1, (int) $request->input('page', 1));
        $total = count($lines);
        $pageLines = array_slice($lines, ($page - 1) * $perPage, $perPage);

        $logs = new LengthAwarePaginator(
            collect($pageLines)->values(),
            $total,
            $perPage,
            $page,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        return view('exam-answer-logs.index', compact('logs', 'examinee', 'filterDate'));
    }

    private function lineDate(string $line): string
    {
        if (preg_match('/time=(\d{4}-\d{2}-\d{2})/', $line, $match)) {
            return $match[1];
        }
        if (preg_match('/\[(\d{4}-\d{2}-\d{2})/', $line, $match)) {
            return $match[1];
        }

        return '';
    }

    private function lineMatchesExaminee(string $line, string $examinee): bool
    {
        if (!preg_match('/examinee=(.*?) \|/', $line, $match)) {
            return false;
        }

        return $this->normalizeName($match[1]) === $this->normalizeName($examinee);
    }

    private function normalizeName(string $name): string
    {
        return mb_strtolower(trim(preg_replace('/\s+/', ' ', $name)));
    }
}
