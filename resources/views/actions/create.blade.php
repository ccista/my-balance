@extends('layouts.app')

@section('title', 'Добавить действие')
@section('header', 'Добавить действие')

@section('content')

<div class="mb-4">
    <h3 class="fw-bold">Новое действие</h3>
    <p class="text-muted">Добавь действие в свой личный справочник.</p>
</div>

<div class="card-custom" style="max-width: 750px;">

    <form action="{{ route('actions.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">Название действия *</label>

            <input type="text"
                   name="name"
                   class="form-control"
                   value="{{ old('name') }}"
                   placeholder="Например: Тренировка"
                   required>

            @error('name')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Категория</label>

            <select name="category_id" class="form-select">
                <option value="">Без категории</option>

                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        @selected(old('category_id') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Описание</label>

            <textarea name="description"
                      class="form-control"
                      rows="3"
                      placeholder="Дополнительная информация">{{ old('description') }}</textarea>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary-custom">
                <i class="bi bi-check-lg me-1"></i>
                Сохранить
            </button>

            <a href="{{ route('actions.index') }}"
               class="btn btn-light">
                Отмена
            </a>
        </div>

    </form>

</div>

@endsection
