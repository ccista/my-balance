@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Редактирование события</h1>
        <p class="text-muted mb-0">Изменение сохранённой записи</p>
    </div>

    <a href="{{ route('events.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Назад
    </a>
</div>

<div class="card card-custom">
    <div class="card-body p-4">
        <form action="{{ route('events.update', $event) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="action_id" class="form-label">Действие</label>
                <select name="action_id" id="action_id" class="form-select" required>
                    @foreach($actions as $action)
                        <option value="{{ $action->id }}"
                            @selected(old('action_id', $event->action_id) == $action->id)>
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
            </div>

            <div class="mb-3">
                <label for="occurred_at" class="form-label">Дата и время</label>
                <input
                    type="datetime-local"
                    name="occurred_at"
                    id="occurred_at"
                    class="form-control"
                    value="{{ old('occurred_at', $event->occurred_at->format('Y-m-d\TH:i')) }}"
                    required
                >
                @error('occurred_at')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="rating" class="form-label">
                    Оценка самочувствия:
                    <strong id="ratingValue">{{ old('rating', $event->rating) }}</strong>/10
                </label>

                <input
                    type="range"
                    name="rating"
                    id="rating"
                    class="form-range"
                    min="1"
                    max="10"
                    value="{{ old('rating', $event->rating) }}"
                    required
                >

                @error('rating')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="description" class="form-label">Описание ощущений</label>
                <textarea
                    name="description"
                    id="description"
                    class="form-control"
                    rows="4"
                    placeholder="Опиши своё самочувствие..."
                >{{ old('description', $event->description) }}</textarea>

                @error('description')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary-custom">
                <i class="bi bi-check-lg"></i> Сохранить изменения
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const ratingInput = document.getElementById('rating');
    const ratingValue = document.getElementById('ratingValue');

    ratingInput.addEventListener('input', function () {
        ratingValue.textContent = this.value;
    });
</script>
@endpush
