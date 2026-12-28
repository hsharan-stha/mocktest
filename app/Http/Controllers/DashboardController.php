<?php

namespace App\Http\Controllers;

use App\Models\ExamAttempt;
use App\Models\Purchase;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $now = now();
        $hourly = array_fill(0, 24, 0);
        $counts = ExamAttempt::whereBetween('started_at', [$now->copy()->startOfDay(), $now])
            ->selectRaw('SUBSTR(started_at, 12, 2) AS start_hour, COUNT(*) AS attempts')
            ->groupBy('start_hour')
            ->pluck('attempts', 'start_hour');

        foreach ($counts as $hour => $count) {
            $hourly[(int) $hour] = (int) $count;
        }

        return view('dashboard', [
            'now' => $now,
            'hourly' => $hourly,
            'totalIncome' => Purchase::where('is_paid', true)->sum('total_amount'),
        ]);
    }
}
