@extends('advertiser.layouts.app')
@section('title', 'Profile')
@section('content')
@push('styles')
<style>
    .avatar-wrapper {
        transition: all 0.3s ease;
    }

    .edit-icon {
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .edit-icon:hover {
        transform: scale(1.1);
    }

    .activity-timeline .activity-item:last-child {
        border-bottom: none !important;
        margin-bottom: 0 !important;
        padding-bottom: 0 !important;
    }

    .modal-content {
        border-radius: 1rem;
    }

    .form-control:focus {
        box-shadow: none;
        border-color: #0d6efd;
    }
</style>
@endpush

<?php
    $user = auth()->user();
?>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <!-- Profile Header -->
                    <div class="text-center position-relative mb-3">
                        <div class="avatar-wrapper position-relative d-inline-block">
                            <img src="{{ $user->avatar }}"
                                class="rounded-circle shadow-sm" width="120" height="120" style="object-fit: cover;"
                                id="preview-image">
                            <label for="image-upload"
                                class="position-absolute bottom-0 end-0 bg-white rounded-circle p-2 shadow-sm cursor-pointer edit-icon">
                                <i class="bx bx-edit text-primary"></i>
                                <input type="file" id="image-upload" class="d-none" accept="image/*"
                                    onchange="handleImageUpload(this)">
                            </label>
                        </div>

                        <!-- Hidden Avatar Upload Form -->
                        <form id="avatar-form" action="{{ route('advertiser.profile.update.image') }}" method="POST"
                            enctype="multipart/form-data" class="d-none">
                            @csrf
                            <input type="file" name="image" id="form-image-input">
                        </form>
                        <h3 class="mt-3 mb-1">{{ $user->name }}</h3>
                        <p class="mb-1">{{ $user->email }}</p>
                        <p class="mb-0">{{ $user->organization_name }}</p>
                    </div>
                    <div class="d-flex justify-content-center gap-3 mb-3">
                        <button class="btn rounded-pill btn-primary px-4" data-bs-toggle="modal"
                            data-bs-target="#editProfileModal">
                            <i class="fas fa-user-edit me-2"></i>Edit Profile
                        </button>
                    </div>
                    <hr>
                    <div class="p-2">
                        <a href="{{ route('notifications.index') }}"
                            class="d-flex justify-content-between align-items-center text-decoration-none text-black mb-3">
                            <span class="d-flex align-items-center">
                                <i class="bx bx-bell me-2 fs-3"></i> Notification
                            </span>
                            <i class="bx bx-chevron-right fs-3"></i>
                        </a>
                        <a href="{{ route('advertiser.profile.changePassword') }}"
                            class="d-flex justify-content-between align-items-center text-decoration-none text-black mb-3">
                            <span class="d-flex align-items-center">
                                <i class="bx bx-lock me-2 fs-3"></i> Change Password
                            </span>
                            <i class="bx bx-chevron-right fs-3"></i>
                        </a>
                    </div>
                    <hr>
                    <div class="p-2">
                        <a href="#"
                            class="d-flex justify-content-between align-items-center text-decoration-none text-black mb-3">
                            <span class="d-flex align-items-center">
                                <i class='bx bx-question-mark fs-3 me-2'></i> Help & Support
                            </span>
                            <i class="bx bx-chevron-right fs-3"></i>
                        </a>
                        <a href="#"
                            class="d-flex justify-content-between align-items-center text-decoration-none text-black mb-3">
                            <span class="d-flex align-items-center">
                                <i class='bx bx-notepad fs-3 me-2'></i> Terms & Conditions
                            </span>
                            <i class="bx bx-chevron-right fs-3"></i>
                        </a>
                        <a href="{{ route('logout') }}"
                            class="d-flex justify-content-between align-items-center text-decoration-none text-black mb-3">
                            <span class="d-flex align-items-center">
                                <i class='bx bx-log-out fs-3 me-2'></i>Log out
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Edit Profile Modal -->
<div class="modal fade" id="editProfileModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0">
            <div class="modal-header border-0">
                <h5 class="modal-title">Edit Profile</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('advertiser.profile.update') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" value="{{ $user->name }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ $user->email }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contact Number</label>
                        <input type="text" name="phone" class="form-control" value="{{ $user->phone }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Organization Name</label>
                        <input type="text" name="organization_name" class="form-control"
                            value="{{ $user->organization_name }}">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Save Changes</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Change Password Modal -->
<div class="modal fade" id="changePasswordModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0">
            <div class="modal-header border-0">
                <h5 class="modal-title">Change Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="#" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Current Password</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">New Password</label>
                        <input type="password" name="new_password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" name="new_password_confirmation" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Update Password</button>
                </form>
            </div>
        </div>
    </div>
</div>
@push('scripts')
<script>
    function handleImageUpload(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('preview-image').src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);

            const formInput = document.getElementById('form-image-input');
            const formData = new FormData();
            formData.append('image', input.files[0]);

            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(input.files[0]);
            formInput.files = dataTransfer.files;

            document.getElementById('avatar-form').submit();
        }
    }

    document.getElementById('avatar-form').addEventListener('submit', function(e) {
        const fileInput = document.getElementById('form-image-input');
        if (!fileInput.files || fileInput.files.length === 0) {
            e.preventDefault();
            alert('Please select an image file');
            return false;
        }

        const file = fileInput.files[0];
        const allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        if (!allowedTypes.includes(file.type)) {
            e.preventDefault();
            alert('Please select a valid image file (JPEG, PNG, or GIF)');
            return false;
        }
    });
</script>

<script>
    document.querySelectorAll('.toggle-password').forEach(button => {
        button.addEventListener('click', function() {
            const input = this.parentElement.querySelector('input');
            const icon = this.querySelector('i');

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('bx-hide');
                icon.classList.add('bx-show');
            } else {
                input.type = 'password';
                icon.classList.remove('bx-show');
                icon.classList.add('bx-hide');
            }
        });
    });
</script>
@endpush
@endsection
