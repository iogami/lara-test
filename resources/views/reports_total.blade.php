@extends('layouts.app')

@section('title', 'Сводный отчёт')

@section('content')
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">Сводный отчёт</h1>

            {{-- Фильтр по месяцу --}}
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" action="{{ route('admin.reports_total') }}">
                        <div class="row">
                            <div class="col-md-3">
                                <label for="month" class="form-label">Месяц</label>
                                <select name="month" id="month" class="form-select">
                                    @for($i = 1; $i <= 12; $i++)
                                        <option value="{{ $i }}" {{ $month == $i ? 'selected' : '' }}>
                                            {{ \Carbon\Carbon::createFromDate(null, $i, 1)->format('F') }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="year" class="form-label">Год</label>
                                <select name="year" id="year" class="form-select">
                                    @for($i = now()->year - 2; $i <= now()->year + 1; $i++)
                                        <option value="{{ $i }}" {{ $year == $i ? 'selected' : '' }}>
                                            {{ $i }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-md-3 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-search"></i> Показать
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Общая статистика --}}
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        Общая выручка за {{ \Carbon\Carbon::createFromDate($year, $month, 1)->format('F Y') }}
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="text-center">
                                <h3 class="text-success">
                                    {{ number_format($totalData['total'], 0, ',', ' ') }} ₽
                                </h3>
                                <p class="text-muted">Общая выручка</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-center">
                                <h3 class="text-info">
                                    {{ $totalData['reports']->count() }}
                                </h3>
                                <p class="text-muted">Менеджеров с отчетами</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Детализация по менеджерам --}}
            @if($totalData['reports']->count() > 0)
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Детализация по менеджерам</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                <tr>
                                    <th>Менеджер</th>
                                    <th>Количество отчетов</th>
                                    <th>Общая выручка</th>
                                    <th>Средняя выручка за день</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($totalData['reports'] as $userReport)
                                    <tr>
                                        <td>{{ $userReport['user'] }}</td>
                                        <td>{{ $userReport['count'] }}</td>
                                        <td>{{ number_format($userReport['total'], 0, ',', ' ') }} ₽</td>
                                        <td>{{ number_format($userReport['total'] / $userReport['count'], 0, ',', ' ') }} ₽</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @else
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    За выбранный период отчеты отсутствуют
                </div>
            @endif
        </div>
    </div>
@endsection
