@extends('admin.layouts.app')
@section('title', 'Permissions')
@section('content')

    <div class="d-flex justify-content-between align-items-end mb-3">
        <h4 class="fw-bold mb-0"><span class="fw-normal">Permissions Management</span></h4>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
            <i class="bx bx-plus"></i> Add New
        </button>
    </div>

    <div class="table-responsive text-nowrap">
        <table class="table table-bordered bg-white">
            <thead>
                <tr>
                    <th>Permission Name</th>
                    <th>Created At</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($permissions as $permission)
                    <tr id="row-{{ $permission->id }}">
                        <td>{{ $permission->name }}</td>
                        <td>{{ $permission->created_at->diffForHumans() }}</td> 
                        <td>
                            <div class="d-flex gap-2">
                                <button class="btn btn-light btn-sm border edit-btn" data-id="{{ $permission->id }}"
                                    data-name="{{ $permission->name }}" data-guard="{{ $permission->guard_name }}">
                                    <i class="bx bx-edit"></i> Edit
                                </button>
                                <button class="btn btn-danger btn-sm delete-btn" data-id="{{ $permission->id }}">
                                    <i class="bx bx-trash"></i> Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                @endforeach

            </tbody>
        </table>
    </div>

    <!-- Create Modal -->
    <div class="modal fade" id="createModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Permission</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="createForm">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Permission Name</label>
                            <input type="text" class="form-control" name="name" required>
                        </div>
                        <input type="hidden" name="guard_name" value="web">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Permission</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="editForm">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Permission Name</label>
                            <input type="text" class="form-control" name="name" id="edit_name" required>
                        </div>
                        <input type="hidden" name="guard_name" value="web">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            // Create Permission
            $('#createForm').on('submit', function(e) {
                e.preventDefault();
                $.ajax({
                    url: "{{ route('admin.permissions.store') }}",
                    method: 'POST',
                    data: $(this).serialize(),
                    success: function(response) {
                        if (response.success) {
                            $('#createModal').modal('hide');
                            window.location.reload();
                        }
                    },
                    error: function(xhr) {
                        let errors = xhr.responseJSON.errors;
                        let errorMessage = '';
                        for (let field in errors) {
                            errorMessage += errors[field][0] + '\n';
                        }
                        alert(errorMessage || 'Error occurred. Please try again.');
                    }
                });
            });

            // Edit Permission
            $('.edit-btn').on('click', function() {
                let id = $(this).data('id');
                let name = $(this).data('name');
                let guard = $(this).data('guard');

                $('#edit_id').val(id);
                $('#edit_name').val(name);
                $('#editModal').modal('show');
            });

            $('#editForm').on('submit', function(e) {
                e.preventDefault();
                let id = $('#edit_id').val();

                $.ajax({
                    url: `{{ route('admin.permissions.update', ['permission' => ':id']) }}`.replace(
                        ':id', id),
                    method: 'PUT',
                    data: $(this).serialize(),
                    success: function(response) {
                        if (response.success) {
                            $('#editModal').modal('hide');
                            window.location.reload();
                        }
                    },
                    error: function(xhr) {
                        let errors = xhr.responseJSON.errors;
                        let errorMessage = '';
                        for (let field in errors) {
                            errorMessage += errors[field][0] + '\n';
                        }
                        alert(errorMessage || 'Error occurred. Please try again.');
                    }
                });
            });


            // Delete Permission
            $('.delete-btn').on('click', function() {
                if (confirm(
                        'Are you sure you want to delete this permission? This action cannot be undone.')) {
                    let id = $(this).data('id');

                    $.ajax({
                        url: `{{ route('admin.permissions.destroy', ['permission' => ':id']) }}`
                            .replace(':id', id),
                        method: 'DELETE',
                        success: function(response) {
                            if (response.success) {
                                $(`#row-${id}`).remove();
                            }
                        },
                        error: function(xhr) {
                            alert('Error occurred. Please try again.');
                        }
                    });
                }
            });

        });
    </script>
@endpush
