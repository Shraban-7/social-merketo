@extends('admin.layouts.app')
@section('title', 'Edit Role')
@section('content')


<div class="card w-50 mx-auto">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-end mb-3">
            <h4 class="fw-bold mb-0"><span class="fw-normal">Edit Role</span></h4>
        </div>

        <form id="editRoleForm">
            <div class="mb-3">
                <label class="form-label">Role Name</label>
                <input type="text" class="form-control" name="title" value="{{ $role->title }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Permissions</label>
                <div class="border rounded p-3" id="editPermissions">
                    @foreach($permissions as $permission)
                        <div class="form-check">
                            <input class="form-check-input permission-checkbox"
                                   type="checkbox"
                                   name="permissions[]"
                                   value="{{ $permission->id }}"
                                   id="perm_{{ $permission->id }}"
                                   @if($role->hasPermissionTo($permission->name)) checked @endif>
                            <label class="form-check-label" for="perm_{{ $permission->id }}">
                                {{ $permission->title }}
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="d-flex justify-content-between">
                <button type="button" class="btn btn-secondary" onclick="history.back()">Back</button>
                @if($role->name != 'super_admin')
                <button type="submit" class="btn btn-primary">Save Changes</button>
                @endif
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Handle Edit Role Form Submission
    $('#editRoleForm').on('submit', function(e) {
        e.preventDefault();

        // Validate if at least one permission is selected
        if ($('.permission-checkbox:checked').length === 0) {
            alert('Please select at least one permission for the role.');
            return;
        }

        var roleId = {{ $role->id }}; // Use the role ID for updating

        $.ajax({
            url: "{{ route('admin.roles.update', ':id') }}".replace(':id', roleId),
            method: 'PUT',
            data: $(this).serialize(),
            success: function(response) {
                if (response.success) {
                    window.location.href = "{{ route('admin.roles.index') }}"; // Redirect after successful update
                } else {
                    alert('Error occurred. Please try again.');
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
});
</script>
@endpush
