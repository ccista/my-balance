
@extends('layouts.app')

@section('content')

<div class="mb-4">
    <h1 class="h3 mb-1">Аналитика</h1>
    <p class="text-muted mb-0">Как разные действия влияют на самочувствие</p>
</div>

{{-- Фильтр периода --}}
<div class="card card-custom mb-4">
    <div class="card-body">
        <form action="{{ route('analytics.index') }}" method="GET"
              class="row g-3 align-items-end">

            <div class="col-md-4">
                <label for="period" class="form-label">Период</label>
                <select name="period" id="period" class="form-select">
                    <option value="7" @selected($period === '7')>
                        Последние 7 дней
                    </option>
                    <option value="30" @selected($period === '30')>
                        Последние 30 дней
                    </option>
                    <option value="90" @selected($period === '90')>
                        Последние 90 дней
                    </option>
                    <option value="all" @selected($period === 'all')>
                        За всё время
                    </option>
                    <option value="custom" @selected($period === 'custom')>
                        Произвольный период
                    </option>
                </select>
            </div>

            <div class="col-md-3 custom-dates">
                <label for="from" class="form-label">С даты</label>
                <input type="date" name="from" id="from"
                       class="form-control"
                       value="{{ request('from') }}">
            </div>

            <div class="col-md-3 custom-dates">
                <label for="to" class="form-label">По дату</label>
                <input type="date" name="to" id="to"
                       class="form-control"
                       value="{{ request('to') }}">
            </div>

            <!-- === === -->
             
            <div class="col-md-3">
                <label for="category_id" class="form-label">Категория</label>
                <select name="category_id" id="category_id" class="form-select">
                    <option value="">Все категории</option>

                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            @selected((string) $categoryId === (string) $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label for="action_id" class="form-label">Действие</label>
                <select name="action_id" id="action_id" class="form-select">
                    <option value="">Все действия</option>

                    @foreach($actions as $action)
                        <option
                            value="{{ $action->id }}"
                            data-category="{{ $action->category_id }}"
                            @selected((string) $actionId === (string) $action->id)>
                            {{ $action->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- === === -->

            <div class="col-md-2">
                <button type="submit" class="btn btn-primary-custom w-100">
                    Применить
                </button>
            </div>
        </form>
    </div>
</div>

{{-- График --}}
<div class="card card-custom mb-4">
    <div class="card-body">
        <h5 class="mb-3">Динамика самочувствия</h5>

        @if($chartLabels->isEmpty())
            <p class="text-muted mb-0">
                Пока нет данных для построения графика.
            </p>
        @else
            <div style="height: 300px;">
                <canvas id="ratingsChart"></canvas>
            </div>
        @endif
    </div>
</div>

{{-- Таблица --}}
<div class="card card-custom">
    <div class="card-body">
        <h5 class="mb-3">Средняя оценка по действиям</h5>

        @if($analytics->isEmpty())
            <p class="text-muted mb-0">
                Пока недостаточно данных для аналитики.
            </p>
        @else
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Действие</th>
                            <th>Событий</th>
                            <th>Средняя оценка</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($analytics as $item)
                            <tr>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->events_count }}</td>
                                <td>
                                    <strong>{{ number_format($item->average_rating, 1) }}</strong>
                                    <span class="text-muted">/ 10</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    // Фильтр дат
    const period = document.getElementById('period');
    const customDates = document.querySelectorAll('.custom-dates');
    const from = document.getElementById('from');
    const to = document.getElementById('to');

    function toggleCustomDates() {
        const isCustom = period.value === 'custom';

        customDates.forEach(element => {
            element.style.display = isCustom ? '' : 'none';
        });

        from.required = isCustom;
        to.required = isCustom;
    }

    period.addEventListener('change', toggleCustomDates);
    toggleCustomDates();

    // График
    const ctx = document.getElementById('ratingsChart');

    if (ctx && typeof Chart !== 'undefined') {
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($chartLabels),
                datasets: [{
                    label: 'Средняя оценка',
                    data: @json($chartValues),
                    borderColor: '#268565',
                    backgroundColor: 'rgba(38, 133, 101, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.3,
                    pointRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        min: 1,
                        max: 10,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    }

    /******  *******/

    // Фильтр категорий и действий
    const categorySelect = document.getElementById('category_id');
    const actionSelect = document.getElementById('action_id');

    function filterActions() {
        const selectedCategory = categorySelect.value;
        const selectedAction = actionSelect.value;

        Array.from(actionSelect.options).forEach(option => {
            if (!option.value) {
                option.hidden = false;
                return;
            }

            const optionCategory = option.dataset.category || '';
            const visible = !selectedCategory ||
                optionCategory === selectedCategory;

            option.hidden = !visible;
        });

        const selectedOption = actionSelect.options[actionSelect.selectedIndex];

        if (selectedOption && selectedOption.hidden) {
            actionSelect.value = '';
        }
    }

    categorySelect.addEventListener('change', filterActions);
    filterActions();

    /******  *******/

});
</script>
@endpush
