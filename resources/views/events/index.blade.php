@extends('layouts.app')

@section('title', 'История — Мой баланс')
@section('header', 'История событий')

@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h3 class="fw-bold mb-1">История событий</h3>
        <p class="text-muted mb-0">
            Все твои записи и оценки самочувствия.
        </p>
    </div>

    <a href="{{ route('events.create') }}" class="btn btn-primary-custom">
        <i class="bi bi-plus-lg me-2"></i>
        Добавить событие
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card-custom">

    @if($events->isEmpty())

        <div class="text-center py-5">
            <i class="bi bi-journal-text fs-1 text-muted"></i>
            <h6 class="mt-3">Событий пока нет</h6>
            <p class="text-muted">
                Добавь первое событие для начала наблюдений.
            </p>
        </div>

    @else

        <div class="table-responsive">
            <table class="table align-middle">

                <thead>
                    <tr class="text-muted small">
                        <th>Действие</th>
                        <th>Категория</th>
                        <th>Дата</th>
                        <th>Оценка</th>
                        <th>Описание</th>
                        <th class="text-end">Действия</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($events as $event)
                        <tr>
                            <td class="fw-semibold">
                                {{ $event->action->name }}
                            </td>

                            <td>
                                {{ $event->action->category?->name ?? '—' }}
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

                            <td style="min-width:200px">
                                {{ $event->description ?: '—' }}
                            </td>

                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('events.edit', $event) }}"
                                    class="btn btn-sm btn-outline-primary"
                                    title="Редактировать">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form action="{{ route('events.destroy', $event) }}"
                                        method="POST"
                                        onsubmit="return confirm('Удалить это событие?');">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger"
                                                title="Удалить">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>


                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>

        <div class="mt-3">
            {{ $events->links() }}
        </div>

    @endif

</div>

@endsection
