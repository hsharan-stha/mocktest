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

        $perPage = 50;
        $page = max(1, (int) $request->input('page', 1));
        $total = count($lines);
        $pageLines = array_slice($lines, ($page - 1) * $perPage, $perPage);

        $logs = new LengthAwarePaginator(
            collect($pageLines)->map(fn ($line, $index) => [
                'number' => $total - (($page - 1) * $perPage) - $index,
                'line' => $line,
                'parsed' => $this->parseLine($line),
            ])->values(),
            $total,
            $perPage,
            $page,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        return view('exam-answer-logs.index', compact('logs'));
    }

    private function parseLine(string $line): array
    {
        $parsed = [
            'time' => '',
            'name' => '',
            'examinee_name' => '',
            'selected_answer' => '',
            'question' => '',
        ];

        if (preg_match('/^\[(.*?)\]/', $line, $timeMatch)) {
            $parsed['time'] = $timeMatch[1];
        }
        if (preg_match('/name=(.*?) \| examinee=(.*?) \| selected_answer=(.*?) \| question=(.*?) \| time=(.*?) \|/', $line, $match)) {
            $parsed['name'] = $match[1];
            $parsed['examinee_name'] = $match[2];
            $parsed['selected_answer'] = $match[3];
            $parsed['question'] = $match[4];
            if ($match[5] !== '') {
                $parsed['time'] = $match[5];
            }
        }

        return $parsed;
    }
}
