<?php

namespace App\Http\Controllers;

use App\Models\ExamAttempt;
use App\Models\Purchase;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $now = now();
        $request->validate(['date' => 'nullable|date_format:Y-m-d|before_or_equal:today']);
        $date = $request->date('date', '!Y-m-d') ?? $now->copy()->startOfDay();
        $daily = [];
        for ($i = 6; $i >= 0; $i--) {
            $daily[$date->copy()->subDays($i)->toDateString()] = 0;
        }
        $hourly = array_fill(0, 24, 0);
        $counts = ExamAttempt::where('started_at', '>=', $date->copy()->subDays(6))
            ->where('started_at', '<', $date->copy()->addDay())
            ->where('started_at', '<=', $now)
            ->selectRaw('SUBSTR(started_at, 1, 13) AS hour_key, COUNT(*) AS attempts')
            ->groupBy('hour_key')
            ->pluck('attempts', 'hour_key');

        foreach ($counts as $hour => $count) {
            $day = substr($hour, 0, 10);
            $daily[$day] += (int) $count;
            if ($day === $date->toDateString()) {
                $hourly[(int) substr($hour, 11)] = (int) $count;
            }
        }

        return view('dashboard', [
            'now' => $now,
            'date' => $date,
            'daily' => $daily,
            'isToday' => $date->isSameDay($now),
            'hourly' => $hourly,
            'totalIncome' => Purchase::where('is_paid', true)->sum('total_amount'),
        ]);
    }
}
