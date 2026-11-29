
@extends('layouts.app')

@section('title', 'Мои действия — Мой баланс')
@section('header', 'Мои действия')

@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h3 class="fw-bold mb-1">Мои действия</h3>
        <p class="text-muted mb-0">
            Управляй своими привычками и действиями.
        </p>
    </div>

    <a href="{{ route('actions.create') }}" class="btn btn-primary-custom">
        <i class="bi bi-plus-lg me-2"></i>
        Добавить действие
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card-custom">

    <div class="d-flex justify-content-between mb-4">
        <h5 class="fw-bold mb-0">Все действия</h5>
        <span class="text-muted small">
            Всего: {{ $actions->count() }}
        </span>
    </div>

    @if($actions->isEmpty())

        <div class="text-center py-5">
            <i class="bi bi-layers fs-1 text-muted"></i>
            <h6 class="mt-3">Пока нет действий</h6>
            <p class="text-muted">Добавь своё первое действие.</p>
        </div>

    @else

        <div class="table-responsive">
            <table class="table align-middle">

                <thead>
                    <tr class="text-muted small">
                        <th>Название</th>
                        <th>Категория</th>
                        <th>Событий</th>
                        <th>Статус</th>
                        <th class="text-end">Действия</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($actions as $action)
                        <tr>
                            <td>
                                <div class="fw-semibold">
                                    {{ $action->name }}
                                </div>
                                @if($action->description)
                                    <div class="text-muted small">
                                        {{ $action->description }}
                                    </div>
                                @endif
                            </td>

                            <td>
                                {{ $action->category?->name ?? 'Без категории' }}
                            </td>

                            <td>{{ $action->events_count }}</td>

                            <td>
                                @if($action->is_active)
                                    <span class="badge bg-success-subtle text-success">
                                        Активно
                                    </span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary">
                                        В архиве
                                    </span>
                                @endif
                            </td>

                            <td class="text-end">
                                <a href="{{ route('actions.edit', $action) }}"
                                   class="btn btn-sm btn-light"
                                   title="Редактировать">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('actions.archive', $action) }}"
                                      method="POST"
                                      class="d-inline">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                            class="btn btn-sm btn-light"
                                            title="{{ $action->is_active ? 'В архив' : 'Восстановить' }}">
                                        <i class="bi {{ $action->is_active ? 'bi-archive' : 'bi-arrow-counterclockwise' }}"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>

    @endif

</div>

@endsection
