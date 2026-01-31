@extends('admin.layouts.app')
@section('title', 'Add Advertiser')
@section('content')

<div class="card mb-4 col-xl-8">
    <h5 class="card-header">Create Advertiser Account</h5>
    <div class="card-body">
        <form enctype="multipart/form-data">
            @CSRF
            <div class="row">
                <div class="col-12 mb-3">
                    <label class="form-label">Organization Name</label>
                    <input type="text" class="form-control" name="organization_name" placeholder="Organization Name">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" class="form-control" name="name" placeholder="Full name">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" class="form-control" name="username" placeholder="username (must be unique)">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Email address</label>
                    <input type="email" class="form-control" name="email" placeholder="name@example.com">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Phone</label>
                    <input type="text" class="form-control" name="phone" placeholder="017XXXXXXXXX">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Password</label>
                    <x-password-input :name="'password'" />
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Password Confirmation</label>
                    <x-password-input :name="'password_confirmation'" />
                </div>

                <div class="col-12 mb-3">
                    <x-image-input name="image" />
                </div>
            </div>
            <button type="submit" id="submitBtn" class="btn btn-primary">Create Account</button>
            <p id="errorText" class="text-danger mb-0 mt-2"></p>
        </form>
    </div>
</div>

@push('scripts')
<script>
    $('input[name="name"]').change(function() {
        $('input[name="username"]').val(generateUsername($(this).val()));
    });
    const ERROR_MSG = '#errorText';
    const SUBMIT_BTN = '#submitBtn';
    $(document).ready(function() {
        $('form').on('submit', function(e) {
            clearError(ERROR_MSG);
            disableBtn(SUBMIT_BTN);
            e.preventDefault();
            let formData = new FormData(this);
            $.ajax({
                url: "{{ route('admin.advertisers.store') }}",
                method: "POST",
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    window.location.href = "{{ route('admin.advertisers.index') }}";
                },
                error: function(xhr) {
                    enableBtn(SUBMIT_BTN);
                    showError(ERROR_MSG, xhr.responseJSON.message);
                },
            });
        });
    });
</script>
@endpush

@endsection
