
@extends('layouts.app')

@section('title', 'Главная — Мой баланс')
@section('header', 'Обзор')

@section('content')

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Мой баланс</h3>
            <p class="text-muted mb-0">
                Наблюдай за собой, фиксируй события и анализируй своё состояние.
            </p>
        </div>

        <a href="{{ route('events.create') }}"
        class="btn btn-primary-custom">
            <i class="bi bi-plus-lg me-2"></i>
            Добавить событие
        </a>
    </div>

    {{-- Статистика --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card-custom">
                <div class="d-flex justify-content-between">
                    <div class="stat-label">Всего событий</div>
                    <div class="stat-icon" style="background:#e9f5ef;color:#268565">
                        <i class="bi bi-activity"></i>
                    </div>
                </div>
                <div class="stat-value">{{ $eventsCount }}</div>
                <div class="stat-label mt-1">За всё время</div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card-custom">
                <div class="d-flex justify-content-between">
                    <div class="stat-label">Средняя оценка</div>
                    <div class="stat-icon" style="background:#fff4df;color:#d49a32">
                        <i class="bi bi-star"></i>
                    </div>
                </div>
                <div class="stat-value">
                    {{ $averageRating !== null ? number_format($averageRating, 1) : '—' }}
                    <small class="fs-6 text-muted">/ 10</small>
                </div>
                <div class="stat-label mt-1">Самочувствие</div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card-custom">
                <div class="d-flex justify-content-between">
                    <div class="stat-label">Активные действия</div>
                    <div class="stat-icon" style="background:#eaf0ff;color:#5578cf">
                        <i class="bi bi-layers"></i>
                    </div>
                </div>
                <div class="stat-value">{{ $actionsCount }}</div>
                <div class="stat-label mt-1">В моём справочнике</div>
            </div>
        </div>

    </div>

    {{-- Последние события --}}
    <div class="card-custom">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5 class="fw-bold mb-1">Последние события</h5>
                <div class="text-muted small">
                    Твои последние записи
                </div>
            </div>

            <a href="#" class="text-decoration-none"
               style="color:var(--primary)">
                Вся история
            </a>
        </div>

        @if($events->isEmpty())

            <div class="text-center py-5">
                <i class="bi bi-journal-text fs-1 text-muted"></i>

                <h6 class="mt-3 fw-semibold">
                    Пока нет событий
                </h6>

                <p class="text-muted mb-0">
                    Добавь первое событие, чтобы начать наблюдения за собой.
                </p>
            </div>

        @else

            <div class="table-responsive">
                <table class="table align-middle mb-0">

                    <thead>
                        <tr class="text-muted small">
                            <th>Действие</th>
                            <th>Дата</th>
                            <th>Оценка</th>
                            <th>Описание</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($events as $event)
                            <tr>
                                <td class="fw-semibold">
                                    {{ $event->action->name }}
                                </td>

                                <td class="text-muted">
                                    {{ $event->occurred_at->format('d.m.Y H:i') }}
                                </td>

                                <td>
                                    <span class="badge rounded-pill
                                        {{ $event->rating >= 7 ? 'bg-success-subtle text-success' :
                                           ($event->rating >= 4 ? 'bg-warning-subtle text-warning' :
                                           'bg-danger-subtle text-danger') }}">
                                        {{ $event->rating }}/10
                                    </span>
                                </td>

                                <td class="text-muted">
                                    {{ $event->description ?: '—' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

        @endif

    </div>

@endsection
