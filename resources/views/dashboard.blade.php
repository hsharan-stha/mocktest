<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">Dashboard</h2>
    </x-slot>

    <style>
        .metrics { display:grid; grid-template-columns:repeat(auto-fit,minmax(min(100%,320px),1fr)); gap:20px; }
        .metrics a { padding:26px; border-radius:16px; color:white; background:#2546a1; }
        .metrics a:last-child { background:#09675c; }
        .metrics a:hover { filter:brightness(1.1); }
        .metrics strong { display:block; font-size:clamp(32px,4vw,52px); margin:8px 0; overflow-wrap:anywhere; }
        .metrics small { font-size:14px; opacity:.9; }
        .hour-chart { display:grid; grid-template-columns:repeat(24,1fr); margin-top:28px; font-size:12px; text-align:center; }
        .hour-chart li { min-width:0; }
        .hour-chart .track { height:210px; display:flex; flex-direction:column; justify-content:flex-end; border-bottom:1px solid #94a3b8; background:linear-gradient(to top,#94a3b830 1px,transparent 1px) 0 0/100% 25%; }
        .hour-chart .bar { background:#5273da; width:68%; margin:4px auto 0; border-radius:5px 5px 0 0; min-height:3px; }
        .hour-chart [aria-current] .bar { background:#0d9488; }
        .hour-chart time { display:block; margin-top:8px; }
        .hour-chart.daily { grid-template-columns:repeat(7,minmax(52px,1fr)); }
        .daily .bar { max-width:64px; }
        @media(max-width:760px) {
            .hour-chart { grid-template-columns:repeat(24,32px); }
        }
    </style>

    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8 text-gray-900 dark:text-gray-100">
        <form method="get" action="{{ route('dashboard') }}" class="flex flex-wrap items-center gap-3 mb-6">
            <label for="date" class="font-semibold">Exam date</label>
            <input class="rounded-lg text-gray-900" type="date" required id="date" name="date"
                   value="{{ $date->toDateString() }}" max="{{ $now->toDateString() }}">
            <button class="bg-blue-600 text-white rounded-lg px-4 py-2">Apply</button>
            <a class="underline" href="{{ route('dashboard') }}">Today</a>
            @error('date') <span class="text-red-600">{{ $message }}</span> @enderror
        </form>
        <div class="metrics">
            <a href="{{ route('exam-attempts.index') }}">
                {{ $isToday ? "Today's exam attempts" : 'Exam attempts' }}
                <strong>{{ number_format(array_sum($hourly)) }}</strong>
                <small>Started on {{ $date->format('D, j M Y') }}</small>
            </a>
            <a href="{{ route('purchase.list') }}">
                Total income
                <strong>Rs. {{ number_format($totalIncome, 2) }}</strong>
                <small>Paid purchases · All time</small>
            </a>
        </div>
        <section class="mt-6 bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6">
            <h3 class="text-xl font-semibold">Attempts by hour · {{ $date->format('j M Y') }}</h3>
            <p class="text-sm mt-1">
                {{ config('app.timezone') }} @if($isToday) · Current hour in teal @endif
            </p>
            @if(!array_sum($hourly))
                <p class="mt-6">No exams started on this date.</p>
            @endif
            <div class="overflow-x-auto">
                <ol class="hour-chart">
                    @foreach($hourly as $hour => $count)
                        @php($label = sprintf('%02d:00', $hour))
                        <li title="{{ $label }} · {{ $count }} attempts" @if($isToday && $hour === $now->hour) aria-current="time" @endif>
                            <div class="track">
                                @if($count)
                                    <b>{{ $count }}</b>
                                    <div class="bar" style="height: {{ 85 * $count / max($hourly) }}%"></div>
                                @elseif(!$isToday || $hour <= $now->hour)
                                    <div class="bar" style="opacity:.45"></div>
                                @endif
                            </div>
                            <time datetime="{{ $label }}">{{ sprintf('%02d', $hour) }}</time>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>
        <section class="mt-6 bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6">
            <h3 class="text-xl font-semibold">Attempts by date</h3>
            <p class="text-sm mt-1">Seven days ending {{ $date->format('j M Y') }} · Select a day to see its hourly counts.</p>
            <div class="overflow-x-auto">
                <ol class="hour-chart daily">
                    @foreach($daily as $day => $count)
                        <li @if($day === $date->toDateString()) aria-current="date" @endif>
                            <a class="block hover:underline" href="{{ route('dashboard', ['date' => $day]) }}">
                                <div class="track">
                                    <b>{{ number_format($count) }}</b>
                                    <div class="bar" style="height: {{ 85 * $count / max(1, max($daily)) }}%"></div>
                                </div>
                                <time datetime="{{ $day }}">{{ \Illuminate\Support\Carbon::parse($day)->format('D j M') }}</time>
                            </a>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>
    </div>
</x-app-layout>
