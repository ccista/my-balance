@extends('layouts.app')

@section('title', 'Редактировать действие')
@section('header', 'Редактирование')

@section('content')

<div class="mb-4">
    <h3 class="fw-bold">Редактирование действия</h3>
</div>

<div class="card-custom" style="max-width: 750px;">

    <form action="{{ route('actions.update', $action) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label fw-semibold">Название *</label>

            <input type="text"
                   name="name"
                   class="form-control"
                   value="{{ old('name', $action->name) }}"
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
                        @selected(old('category_id', $action->category_id) == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Описание</label>

            <textarea name="description"
                      class="form-control"
                      rows="3">{{ old('description', $action->description) }}</textarea>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary-custom">
                Сохранить изменения
            </button>

            <a href="{{ route('actions.index') }}" class="btn btn-light">
                Отмена
            </a>
        </div>

    </form>

</div>

@endsection
