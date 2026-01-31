@extends('admin.layouts.app')
@section('title', 'Admin Management')
@section('content')

    <div class="d-flex justify-content-between align-items-end mb-3">
        <h4 class="fw-bold mb-0"><span class="fw-normal">Admins</span></h4>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createUserModal">
            <i class="bx bx-plus"></i> Add New
        </button>
    </div>

    <div class="table-responsive text-nowrap">
        <table class="table table-bordered bg-white">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>User Name</th>
                    <th>Email</th>
                    <th>Roles</th>
                    <th>Created At</th>
                    @if (auth()->user()->can('users.edit'))
                        <th>Actions</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td class="name">{{ $user->name }}</td>
                        <td class="username">{{ $user->username }}</td>
                        <td class="email">{{ $user->email }}</td>
                        <td class="d-flex flex-wrap gap-1">
                            @foreach ($user->roles as $role)
                                <span class="badge bg-primary me-1">{{ $role->title }}</span>
                                <span class="d-none roles">{{ $role->id }}</span>
                            @endforeach
                        </td>
                        <td>{{ $user->created_at->format('d/m/Y') }}</td>
                        @if (auth()->user()->can('users.edit'))
                            <td>
                                <div class="d-flex gap-2">
                                    {{-- <a href="{{ route('admin.users.edit', $user->id) }}"
                                    class="btn btn-light btn-sm border edit-btn">
                                    <i class="bx bx-edit"></i> Edit
                                </a> --}}
                                    <button class="btn btn-light btn-sm border editBtn" data-id="{{ $user->id }}">
                                        <i class="bx bx-edit"></i> Edit
                                    </button>
                                </div>
                            </td>
                        @endif

                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Create User Modal -->
    <div class="modal fade" id="createUserModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Create New User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="createUserForm" action="{{ route('admin.users.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="row mb-3">
                            <div class=" col-md-6">
                                <label class="form-label">Name</label>
                                <input type="text" class="form-control" name="name" required>
                            </div>
                            <div class=" col-md-6">
                                <label class="form-label">UserName</label>
                                <input type="text" class="form-control" name="username" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Role</label>
                                <select name="roles" class="form-control" id="roles-select">
                                    @foreach ($roles as $role)
                                        <option value="{{ $role->id }}">{{ $role->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Password</label>
                                <input type="password" class="form-control" name="password" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Confirm Password</label>
                                <input type="password" class="form-control" name="password_confirmation" required>
                            </div>
                        </div>
                    </div>
                        <div class="modal-footer d-flex justify-content-between">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Create User</button>
                        </div>
                </form>
            </div>
        </div>
    </div>


    <!-- Edit Modal -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="editForm" action="{{ route('admin.users.update') }}" method="POST">
                    @csrf

                    <input type="hidden" class="form-control" name="id" value="">
                    <div class="modal-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Name</label>
                                <input type="text" class="form-control" name="name" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">UserName</label>
                                <input type="text" class="form-control" name="username" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Role</label>
                                <select name="roles" class="form-control" id="roles-select">
                                    @foreach ($roles as $role)
                                        <option value="{{ $role->id }}">{{ $role->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Password</label>
                                <input type="password" class="form-control" name="password"
                                    placeholder="Leave blank to keep current password">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Confirm Password</label>
                                <input type="password" class="form-control" name="password_confirmation"
                                    placeholder="Leave blank to keep current password">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer d-flex justify-content-between">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Update User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        $('.editBtn').on('click', function() {
            let btn = $(this);
            let tr = btn.closest('tr');

            $('#editForm input[name="id"]').val(btn.data('id'));
            $('#editForm input[name="name"]').val(tr.find('.name').text());
            $('#editForm input[name="username"]').val(tr.find('.username').text());
            $('#editForm input[name="email"]').val(tr.find('.email').text());
            $('#editForm select[name="roles"]').val(tr.find('.roles').map(function() {
                return $(this).text();
            }).get()).trigger('change');

            $('#editModal').modal('show');
        });
    </script>
@endpush
