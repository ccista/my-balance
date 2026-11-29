<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AnalyticsController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'period' => 'nullable|in:7,30,90,all,custom',
            'from' => 'required_if:period,custom|nullable|date',
            'to' => 'required_if:period,custom|nullable|date|after_or_equal:from',
        ]);

        $period = $validated['period'] ?? '30';

        // Базовый запрос с учётом периода
        $eventsQuery = Event::query();

        if ($period === 'custom') {
            $eventsQuery
                ->whereDate('occurred_at', '>=', $validated['from'])
                ->whereDate('occurred_at', '<=', $validated['to']);
        } elseif ($period !== 'all') {
            $days = (int) $period;

            $eventsQuery->where(
                'occurred_at',
                '>=',
                now()->subDays($days - 1)->startOfDay()
            );
        }

        // Средняя оценка по действиям
        $analytics = (clone $eventsQuery)
            ->join('actions', 'events.action_id', '=', 'actions.id')
            ->select(
                'actions.id',
                'actions.name',
                DB::raw('COUNT(events.id) as events_count'),
                DB::raw('ROUND(AVG(events.rating), 1) as average_rating')
            )
            ->groupBy('actions.id', 'actions.name')
            ->orderByDesc('average_rating')
            ->get();

        // Средняя оценка по дням
        $dailyRatings = (clone $eventsQuery)
            ->selectRaw('DATE(occurred_at) as event_date')
            ->selectRaw('ROUND(AVG(rating), 1) as average_rating')
            ->groupByRaw('DATE(occurred_at)')
            ->orderBy('event_date')
            ->get();

        $chartLabels = $dailyRatings->pluck('event_date');
        $chartValues = $dailyRatings->pluck('average_rating');

        return view('analytics.index', compact(
            'analytics',
            'chartLabels',
            'chartValues',
            'period'
        ));
    }
}
