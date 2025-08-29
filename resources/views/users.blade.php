@extends('layouts.app')

@section('title', 'Управление пользователями')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>Сотрудники</h1>
                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#userModal" onclick="openCreateUserModal()">
                    <i class="fas fa-plus"></i> Создать пользователя
                </button>
            </div>

            <div class="card">
                <div class="card-body">
                    @if($users->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                <tr>
                                    <th>ФИО</th>
                                    <th>Логин</th>
                                    <th>Email</th>
                                    <th>Роль</th>
                                    <th>Действия</th>
                                </tr>
                                </thead>
                                <tbody id="usersTable">
                                @foreach($users as $user)
                                    <tr data-user-id="{{ $user->id }}">
                                        <td>{{ $user->fullname }}</td>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>
                                            <span class="badge {{ $user->role === 1 ? 'bg-danger' : 'bg-info' }}">
                                                {{ $user->role === 1 ? 'Администратор' : 'Менеджер' }}
                                            </span>
                                        </td>
                                        <td>
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-primary me-1"
                                                    onclick="openEditUserModal({{ $user->id }}, '{{ $user->name }}', '{{ $user->fullname }}', '{{ $user->email }}', {{ $user->role }})">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-danger"
                                                    onclick="deleteUser({{ $user->id }})">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i>
                            Пользователи отсутствуют
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Модальное окно для создания/редактирования пользователя --}}
    <div class="modal fade" id="userModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="userModalTitle">Создать пользователя</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="userForm">
                        <input type="hidden" id="userIdField" name="id">

                        <div class="mb-3">
                            <label for="userName" class="form-label">Логин</label>
                            <input type="text" class="form-control" id="userName" name="name" required>
                            <div class="invalid-feedback" id="nameError"></div>
                        </div>

                        <div class="mb-3">
                            <label for="userFullname" class="form-label">ФИО</label>
                            <input type="text" class="form-control" id="userFullname" name="fullname" required>
                            <div class="invalid-feedback" id="fullnameError"></div>
                        </div>

                        <div class="mb-3">
                            <label for="userEmail" class="form-label">Email</label>
                            <input type="email" class="form-control" id="userEmail" name="email" required>
                            <div class="invalid-feedback" id="emailError"></div>
                        </div>

                        <div class="mb-3">
                            <label for="userPassword" class="form-label">Пароль</label>
                            <input type="password" class="form-control" id="userPassword" name="password">
                            <div class="invalid-feedback" id="passwordError"></div>
                            <small class="form-text text-muted" id="passwordHelp" style="display: none;">
                                Оставьте пустым, чтобы не изменять пароль
                            </small>
                        </div>

                        <div class="mb-3">
                            <label for="userRole" class="form-label">Роль</label>
                            <select class="form-select" id="userRole" name="role" required>
                                <option value="">Выберите роль</option>
                                <option value="1">Администратор</option>
                                <option value="2">Менеджер</option>
                            </select>
                            <div class="invalid-feedback" id="roleError"></div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                    <button type="button" class="btn btn-primary" onclick="saveUser()">Сохранить</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        let isEditingUser = false;

        function openCreateUserModal() {
            isEditingUser = false;
            $('#userModalTitle').text('Создать пользователя');
            $('#userForm')[0].reset();
            $('#userIdField').val('');
            $('#passwordHelp').hide();
            $('#userPassword').attr('required', true);
            clearUserErrors();
        }

        function openEditUserModal(id, name, fullname, email, role) {
            isEditingUser = true;
            $('#userModalTitle').text('Редактировать пользователя');
            $('#userIdField').val(id);
            $('#userName').val(name);
            $('#userFullname').val(fullname);
            $('#userEmail').val(email);
            $('#userRole').val(role);
            $('#userPassword').val('').attr('required', false);
            $('#passwordHelp').show();
            $('#userModal').modal('show');
            clearUserErrors();
        }

        function saveUser() {
            const formData = {
                name: $('#userName').val(),
                fullname: $('#userFullname').val(),
                email: $('#userEmail').val(),
                password: $('#userPassword').val(),
                role: $('#userRole').val()
            };

            if (isEditingUser) {
                formData.id = $('#userIdField').val();
            }

            $.ajax({
                url: '{{ route("admin.users.save") }}',
                method: 'POST',
                data: formData,
                success: function(response) {
                    $('#userModal').modal('hide');

                    if (isEditingUser) {
                        updateUserInTable(response);
                    } else {
                        addUserToTable(response);
                    }

                    showAlert('Пользователь успешно сохранен', 'success');
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        const errors = xhr.responseJSON.errors;
                        displayUserErrors(errors);
                    } else {
                        showAlert('Произошла ошибка при сохранении', 'danger');
                    }
                }
            });
        }

        function deleteUser(id) {
            if (confirm('Точно удалить?')) {
                $.ajax({
                    url: `/admin/users/${id}`,
                    method: 'DELETE',
                    success: function(response) {
                        $(`tr[data-user-id="${id}"]`).remove();
                        showAlert('Пользователь успешно удален', 'success');
                    },
                    error: function(xhr) {
                        showAlert('Произошла ошибка при удалении', 'danger');
                    }
                });
            }
        }

        function addUserToTable(user) {
            const roleText = user.role === 1 ? 'Администратор' : 'Менеджер';
            const roleBadge = user.role === 1 ? 'bg-danger' : 'bg-info';

            const newRow = `
        <tr data-user-id="${user.id}">
            <td>${user.fullname}</td>
            <td>${user.name}</td>
            <td>${user.email}</td>
            <td>
                <span class="badge ${roleBadge}">
                    ${roleText}
                </span>
            </td>
            <td>
                <button type="button"
                        class="btn btn-sm btn-outline-primary me-1"
                        onclick="openEditUserModal(${user.id}, '${user.name}', '${user.fullname}', '${user.email}', ${user.role})">
                    <i class="fas fa-edit"></i>
                </button>
                <button type="button"
                        class="btn btn-sm btn-outline-danger"
                        onclick="deleteUser(${user.id})">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        </tr>
    `;

            $('#usersTable').prepend(newRow);
        }

        function updateUserInTable(user) {
            const row = $(`tr[data-user-id="${user.id}"]`);
            row.find('td').eq(0).text(user.fullname);
        }

        function displayUserErrors(errors) {
            clearUserErrors();

            Object.keys(errors).forEach(field => {
                $(`#user${field.charAt(0).toUpperCase() + field.slice(1)}`).addClass('is-invalid');
                $(`#${field}Error`).text(errors[field][0]);
            });
        }

        function clearUserErrors() {
            $('#userModal .is-invalid').removeClass('is-invalid');
            $('#userModal .invalid-feedback').text('');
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
