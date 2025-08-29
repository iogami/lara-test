@extends('layouts.app')

@section('title', 'Отчеты')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>Отчеты</h1>
                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#reportModal" onclick="openCreateModal()">
                    <i class="fas fa-plus"></i> Создать отчет
                </button>
            </div>

            @if($user->role === 1)
                {{-- Фильтры для администратора --}}
                <div class="card mb-4">
                    <div class="card-body">
                        <form method="GET" action="{{ route('admin.reports') }}">
                            <div class="row">
                                <div class="col-md-4">
                                    <label for="user_id" class="form-label">Менеджер</label>
                                    <select name="user_id" id="user_id" class="form-select">
                                        <option value="">Все менеджеры</option>
                                        @foreach($managers as $manager)
                                            <option value="{{ $manager->id }}"
                                                {{ request('user_id') == $manager->id ? 'selected' : '' }}>
                                                {{ $manager->fullname }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="start_date" class="form-label">Дата начала</label>
                                    <input type="date" name="start_date" id="start_date"
                                           class="form-control" value="{{ request('start_date') }}">
                                </div>
                                <div class="col-md-3">
                                    <label for="end_date" class="form-label">Дата конца</label>
                                    <input type="date" name="end_date" id="end_date"
                                           class="form-control" value="{{ request('end_date') }}">
                                </div>
                                <div class="col-md-2 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="fas fa-filter"></i> Фильтр
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            @endif

            {{-- Список отчетов --}}
            <div class="card">
                <div class="card-body">
                    @if($reports->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                <tr>
                                    @if($user->role === 1)
                                        <th>Менеджер</th>
                                    @endif
                                    <th>Адрес</th>
                                    <th>Выручка за день</th>
                                    <th>Дата отчета</th>
                                    @if($user->role === 2)
                                        <th>Действия</th>
                                    @endif
                                </tr>
                                </thead>
                                <tbody id="reportsTable">
                                @foreach($reports as $report)
                                    <tr data-report-id="{{ $report->id }}">
                                        @if($user->role === 1)
                                            <td>{{ $report->user->fullname ?? 'Не указан' }}</td>
                                        @endif
                                        <td>{{ $report->address }}</td>
                                        <td>{{ number_format($report->day_revenue, 0, ',', ' ') }} ₽</td>
                                        <td>{{ $report->report_date->format('d.m.Y') }}</td>
                                        @if($user->role === 2)
                                            <td>
                                                @if(\Carbon\Carbon::now()->format('Y-m') === $report->report_date->format('Y-m'))
                                                    <button type="button"
                                                            class="btn btn-sm btn-outline-primary"
                                                            onclick="openEditModal({{ $report->id }}, '{{ $report->address }}', {{ $report->day_revenue }})">
                                                        <i class="fas fa-edit"></i> Редактировать
                                                    </button>
                                                @endif
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i>
                            Отчеты отсутствуют
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Модальное окно для создания/редактирования отчета --}}
    <div class="modal fade" id="reportModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="reportModalTitle">Создать отчет</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="reportForm">
                        <input type="hidden" id="reportId" name="id">
                        <input type="hidden" id="userId" name="user_id" value="{{ auth()->id() }}">

                        <div class="mb-3">
                            <label for="fullname" class="form-label">ФИО менеджера</label>
                            <input type="text" class="form-control" id="fullname" value="{{ auth()->user()->fullname }}" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label">Адрес</label>
                            <input type="text" class="form-control" id="address" name="address" required>
                            <div class="invalid-feedback" id="addressError"></div>
                        </div>

                        <div class="mb-3">
                            <label for="day_revenue" class="form-label">Выручка за день</label>
                            <input type="number" class="form-control" id="day_revenue" name="day_revenue" min="0" required>
                            <div class="invalid-feedback" id="dayRevenueError"></div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                    <button type="button" class="btn btn-primary" onclick="saveReport()">Сохранить</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        let isEditing = false;

        function openCreateModal() {
            isEditing = false;
            $('#reportModalTitle').text('Создать отчет');
            $('#reportForm')[0].reset();
            $('#reportId').val('');
            clearErrors();
        }

        function openEditModal(id, address, dayRevenue) {
            isEditing = true;
            $('#reportModalTitle').text('Редактировать отчет');
            $('#reportId').val(id);
            $('#address').val(address);
            $('#day_revenue').val(dayRevenue);
            $('#reportModal').modal('show');
            clearErrors();
        }

        function saveReport() {
            const formData = {
                address: $('#address').val(),
                day_revenue: $('#day_revenue').val(),
                user_id: $('#userId').val()
            };

            if (isEditing) {
                formData.id = $('#reportId').val();
            }

            $.ajax({
                url: '{{ route("admin.reports.save") }}',
                method: 'POST',
                data: formData,
                success: function(response) {
                    $('#reportModal').modal('hide');

                    if (isEditing) {
                        updateReportInTable(response);
                    } else {
                        addReportToTable(response);
                    }

                    showAlert('Отчет успешно сохранен', 'success');
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        const errors = xhr.responseJSON.errors;
                        displayErrors(errors);
                    } else {
                        showAlert('Произошла ошибка при сохранении', 'danger');
                    }
                }
            });
        }

        function addReportToTable(report) {
            const newRow = `
        <tr data-report-id="${report.id}">
            @if($user->role === 1)
            <td>${report.user_fullname}</td>
            @endif
            <td>${report.address}</td>
            <td>${Number(report.day_revenue).toLocaleString()} ₽</td>
            <td>${report.report_date}</td>
            @if($user->role === 2)
            <td>
                <button type="button"
                        class="btn btn-sm btn-outline-primary"
                        onclick="openEditModal(${report.id}, '${report.address}', ${report.day_revenue})">
                        <i class="fas fa-edit"></i> Редактировать
                    </button>
                </td>
            @endif
            </tr>
`;

            $('#reportsTable').prepend(newRow);
        }

        function updateReportInTable(report) {
            const row = $(`tr[data-report-id="${report.id}"]`);
            const addressCell = row.find('td').eq(@if($user->role === 1) 1 @else 0 @endif);
            const revenueCell = row.find('td').eq(@if($user->role === 1) 2 @else 1 @endif);

            addressCell.text(report.address);
            revenueCell.text(Number(report.day_revenue).toLocaleString() + ' ₽');
        }

        function displayErrors(errors) {
            clearErrors();

            if (errors.address) {
                $('#address').addClass('is-invalid');
                $('#addressError').text(errors.address[0]);
            }

            if (errors.day_revenue) {
                $('#day_revenue').addClass('is-invalid');
                $('#dayRevenueError').text(errors.day_revenue[0]);
            }
        }

        function clearErrors() {
            $('.is-invalid').removeClass('is-invalid');
            $('.invalid-feedback').text('');
        }

        function showAlert(message, type) {
            const alert = `
        <div class="alert alert-${type} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;

            $('main .container').prepend(alert);

            setTimeout(() => {
                $('.alert').alert('close');
            }, 3000);
        }
    </script>
@endpush
