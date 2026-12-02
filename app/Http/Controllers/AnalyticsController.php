<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Category;
use App\Models\Action;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'period' => 'nullable|in:7,30,90,all,custom',
            'from' => 'required_if:period,custom|nullable|date',
            'to' => 'required_if:period,custom|nullable|date|after_or_equal:from',
            'category_id' => 'nullable|exists:categories,id',
            'action_id' => 'nullable|exists:actions,id',
        ]);

        $period = $validated['period'] ?? '30';
        $categoryId = $validated['category_id'] ?? null;
        $actionId = $validated['action_id'] ?? null;

        // Базовый запрос событий
        $eventsQuery = Event::query();

        // Фильтр периода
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

        // Фильтр категории
        if ($categoryId) {
            $eventsQuery->whereHas('action', function ($query) use ($categoryId) {
                $query->where('category_id', $categoryId);
            });
        }

        // Фильтр действия
        if ($actionId) {
            $eventsQuery->where('action_id', $actionId);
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

        // Данные для фильтров
        $categories = Category::orderBy('name')->get();

        $actions = Action::orderBy('name')->get();

        return view('analytics.index', compact(
            'analytics',
            'chartLabels',
            'chartValues',
            'period',
            'categories',
            'actions',
            'categoryId',
            'actionId'
        ));
    }
}
