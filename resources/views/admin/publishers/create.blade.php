@extends('admin.layouts.app')
@section('title', 'Add Publisher')
@section('content')
    <div class="card mb-4 col-xl-8">
        <h5 class="card-header">Create Publisher Account</h5>
        <div class="card-body">
            <form enctype="multipart/form-data">
                @CSRF
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" name="name" placeholder="Full name">
                        @error('name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" class="form-control" name="username" placeholder="username (must be unique)">
                        @error('username')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email address</label>
                        <input type="email" class="form-control" name="email" placeholder="name@example.com">
                        @error('email')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" class="form-control" name="phone" placeholder="017XXXXXXXXX">
                        @error('phone')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Password</label>
                        <x-password-input :name="'password'" />
                        @error('password')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Password Confirmation</label>
                        <x-password-input :name="'password_confirmation'" />
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="select2Multiple" class="form-label">Select Categories</label>
                        <select id="select2Multiple" class="select2 form-select" name="category_ids[]" multiple>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 mb-3">
                        <x-image-input name="image" />
                        @error('image')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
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
                        url: "{{ route('admin.publishers.store') }}",
                        method: "POST",
                        data: formData,
                        contentType: false,
                        processData: false,
                        success: function(response) {
                            window.location.href = "{{ route('admin.publishers.index') }}";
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
