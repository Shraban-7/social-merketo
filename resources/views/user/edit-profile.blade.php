@extends('admin.layouts.app')
@section('title', 'Edit Profile')
@section('content')

    <div class="card mb-4 col-xl-8">
        <h5 class="card-header">Edit Profile</h5>
        <div class="card-body">
            <div class="avatar mb-3">
                <img src="{{ $user->avatar }}" alt class="w-px-50 h-auto rounded-circle" />
            </div>
            <form action="" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" class="form-control" name="name" value="{{ $user->name }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Username</label>
                        <input type="email" class="form-control" disabled value="{{ $user->username }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" value="{{ $user->email }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Phone</label>
                        <input type="tel" class="form-control" name="phone" value="{{ $user->phone }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">New Password</label>
                        <x-password-input :name="'password'" />
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Confirm Password</label>
                        <x-password-input :name="'password_confirmation'" />
                    </div>
                </div>
                <div class="mb-3">
                    <x-image-input />
                </div>

                <button type="submit" class="btn btn-primary">Update Profile</button>
            </form>
        </div>
    </div>

@endsection
