@extends('admin.layouts.app')
@section('title', 'Add Publisher')
@section('content')

    @push('styles')
        <link rel="stylesheet" href="{{ asset('admin/assets/vendor/libs/select2/select2.css') }}">
    @endpush

    <div class="card mb-4 col-xl-8">
        <h5 class="card-header">Edit Publisher Account</h5>
        <div class="card-body">
            <form enctype="multipart/form-data">
                @CSRF
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" name="name" value="{{ $user->name }}"
                            placeholder="Full name">
                        @error('name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" class="form-control" name="username" value="{{ $user->username }}"
                            placeholder="username (must be unique)" required>
                        @error('username')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email address</label>
                        <input type="email" class="form-control" name="email" value="{{ $user->email }}"
                            placeholder="name@example.com" required>
                        @error('email')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" class="form-control" name="phone" value="{{ $user->phone }}"
                            placeholder="017XXXXXXXXX" required>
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
                        <select id="select2Multiple" class="select2 form-select" name="category_ids[]" multiple required>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @if ($selectedCategories->contains('category_id', $category->id)) selected @endif>
                                    {{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 mb-3">
                        <x-image-input name="image" :src="$user->avatar" />
                        @error('image')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <button type="submit" id="submitBtn" class="btn btn-primary">Update Account</button>
                <p id="errorText" class="text-danger mb-0"></p>
            </form>
        </div>
    </div>

    @push('scripts')
        <script src="{{ asset('admin/assets/vendor/libs/select2/select2.js') }}"></script>
        <script src="{{ asset('admin/assets/js/select2.js') }}"></script>
        <script>
            $('input[name="name"]').change(function() {
                $('input[name="username"]').val(generateUsername($(this).val()));
            });
            $(document).ready(function() {
                $('form').on('submit', function(e) {
                    e.preventDefault();
                    clearError();
                    disableBtn();
                    let formData = new FormData(this);
                    $.ajax({
                        url: "{{ route('admin.publishers.update', $user->username) }}",
                        method: "POST",
                        data: formData,
                        contentType: false,
                        processData: false,
                        success: function(response) {
                            window.location.href = "{{ route('admin.publishers.index') }}";
                        },
                        error: function(xhr) {
                            enableBtn();
                            showError(xhr.responseJSON.message);
                        },
                    });
                });
            });
        </script>
    @endpush

@endsection
