@extends('layouts.app')

@section('title', 'Добавить событие — Мой баланс')
@section('header', 'Добавить событие')

@section('content')

<div class="mb-4">
    <h3 class="fw-bold mb-1">Новое событие</h3>
    <p class="text-muted mb-0">
        Зафиксируй действие и оцени своё состояние.
    </p>
</div>

<div class="card-custom" style="max-width: 800px;">

    <form action="{{ route('events.store') }}" method="POST">
        @csrf

        {{-- Действие --}}
        <div class="mb-4">
            <label class="form-label fw-semibold">
                Что произошло?
            </label>

            <select name="action_id" class="form-select" required>
                <option value="">Выбери действие</option>

                @foreach($actions as $action)
                    <option value="{{ $action->id }}"
                        @selected(old('action_id') == $action->id)>
                        {{ $action->name }}
                        @if($action->category)
                            — {{ $action->category->name }}
                        @endif
                    </option>
                @endforeach
            </select>

            @error('action_id')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror

            @if($actions->isEmpty())
                <div class="alert alert-warning mt-2">
                    У тебя пока нет активных действий.
                    <a href="{{ route('actions.create') }}">
                        Добавить действие
                    </a>
                </div>
            @endif
        </div>

        {{-- Дата --}}
        <div class="mb-4">
            <label class="form-label fw-semibold">
                Дата и время события
            </label>

            <input type="datetime-local"
                   name="occurred_at"
                   class="form-control"
                   value="{{ old('occurred_at', now()->format('Y-m-d\TH:i')) }}"
                   required>

            @error('occurred_at')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        {{-- Оценка --}}
        <div class="mb-4">

            <div class="d-flex justify-content-between align-items-center mb-2">
                <label class="form-label fw-semibold mb-0">
                    Оценка самочувствия
                </label>

                <div class="fs-3 fw-bold" style="color:var(--primary)">
                    <span id="ratingValue">{{ old('rating', 7) }}</span>
                    <small class="fs-6 text-muted">/ 10</small>
                </div>
            </div>

            <input type="range"
                   name="rating"
                   id="rating"
                   class="form-range"
                   min="1"
                   max="10"
                   step="1"
                   value="{{ old('rating', 7) }}"
                   style="accent-color:var(--primary)">

            <div class="d-flex justify-content-between text-muted small">
                <span>1 — Очень плохо</span>
                <span>10 — Отлично</span>
            </div>

            @error('rating')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror

        </div>

        {{-- Описание --}}
        <div class="mb-4">
            <label class="form-label fw-semibold">
                Описание ощущений
            </label>

            <textarea name="description"
                      class="form-control"
                      rows="5"
                      placeholder="Что ты чувствуешь? Как настроение? Есть ли прилив энергии, усталость или другие ощущения?">{{ old('description') }}</textarea>

            <div class="form-text">
                Записывай любые наблюдения — даже небольшие детали могут оказаться полезными.
            </div>

            @error('description')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit"
                    class="btn btn-primary-custom"
                    @disabled($actions->isEmpty())>
                <i class="bi bi-check-lg me-1"></i>
                Сохранить событие
            </button>

            <a href="{{ route('events.index') }}"
               class="btn btn-light">
                Отмена
            </a>
        </div>

    </form>

</div>

@endsection

@push('scripts')
<script>
    const rating = document.getElementById('rating');
    const ratingValue = document.getElementById('ratingValue');

    rating.addEventListener('input', function () {
        ratingValue.textContent = this.value;
    });
</script>
@endpush