@extends('advertiser.layouts.app')
@section('title', 'Change Password')
@section('content')
    <div class="container">
        <div class="card mb-4 col-xl-8 mx-auto">
            <h5 class="card-header">Change Password</h5>
            <div class="card-body">
                <form action="{{ route('advertiser.profile.update.password') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">New Password</label>
                            <x-password-input :name="'password'" />
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Confirm Password</label>
                            <x-password-input :name="'password_confirmation'" />
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Update Password</button>
                </form>
            </div>
        </div>
    </div>
@endsection
