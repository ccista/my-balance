
@extends('layouts.app')

@section('title', 'Категории — Мой баланс')
@section('header', 'Категории')

@section('content')

<div class="mb-4">
    <h3 class="fw-bold mb-1">Категории</h3>
    <p class="text-muted mb-0">
        Группируй свои действия для удобной аналитики.
    </p>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="row g-4">

    {{-- Добавление категории --}}
    <div class="col-lg-4">

        <div class="card-custom">

            <h5 class="fw-bold mb-4">Новая категория</h5>

            <form action="{{ route('categories.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Название *</label>

                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name') }}"
                           placeholder="Например: Спорт"
                           required>

                    @error('name')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Цвет</label>

                    <input type="color"
                           name="color"
                           class="form-control form-control-color"
                           value="{{ old('color', '#268565') }}">
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Иконка</label>

                    <input type="text"
                           name="icon"
                           class="form-control"
                           value="{{ old('icon') }}"
                           placeholder="Например: bi-activity">
                    <div class="form-text">
                        Название иконки Bootstrap Icons.
                    </div>
                </div>

                <button type="submit" class="btn btn-primary-custom w-100">
                    <i class="bi bi-plus-lg me-1"></i>
                    Добавить категорию
                </button>

            </form>

        </div>

    </div>

    {{-- Список категорий --}}
    <div class="col-lg-8">

        <div class="card-custom">

            <div class="d-flex justify-content-between mb-4">
                <h5 class="fw-bold mb-0">Мои категории</h5>

                <span class="text-muted small">
                    Всего: {{ $categories->count() }}
                </span>
            </div>

            @forelse($categories as $category)

                <div class="border rounded-3 p-3 mb-3">

                    <form action="{{ route('categories.update', $category) }}"
                          method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row align-items-center g-2">

                            <div class="col-auto">
                                <input type="color"
                                       name="color"
                                       class="form-control form-control-color"
                                       value="{{ $category->color ?? '#268565' }}">
                            </div>

                            <div class="col">
                                <input type="text"
                                       name="name"
                                       class="form-control"
                                       value="{{ $category->name }}"
                                       required>
                            </div>

                            <div class="col-auto">
                                <span class="badge bg-light text-dark">
                                    {{ $category->actions_count }} действий
                                </span>
                            </div>

                            <div class="col-auto">
                                <button type="submit"
                                        class="btn btn-sm btn-light"
                                        title="Сохранить">
                                    <i class="bi bi-check-lg"></i>
                                </button>
                            </div>

                        </div>

                    </form>

                    <div class="d-flex justify-content-end mt-2">
                        <form action="{{ route('categories.destroy', $category) }}"
                              method="POST"
                              onsubmit="return confirm('Удалить категорию? Действия сохранятся, но останутся без категории.')">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash me-1"></i>
                                Удалить
                            </button>
                        </form>
                    </div>

                </div>

            @empty

                <div class="text-center py-5">
                    <i class="bi bi-folder2-open fs-1 text-muted"></i>
                    <p class="text-muted mt-3">
                        Пока категорий нет.
                    </p>
                </div>

            @endforelse

        </div>

    </div>

</div>

@endsection
