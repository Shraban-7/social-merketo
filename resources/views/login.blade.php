@extends('layouts.app')
@section('title', 'Login')
@section('content')

<div class="d-flex align-items-center justify-content-center h-100">
    <div class="col-12 col-md-8 col-xl-5 ">
        <div class="px-3">
            <h3 class="mb-4">Login</h3>
            <div class="mb-3">
                <label>Email</label>
                <input type="email" class="form-control" value="john-doe@gmail.com">
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input type="password" class="form-control" value="12345678">
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="tncCheck">
                <label class="form-check-label" for="tncCheck">Remember me</label>
            </div>
            <a href="{{ route('dashboard') }}" class="btn btn-primary w-100">Login</a>
            <p class="mt-3 text-center">Forgot Password?</p>
        </div>
    </div>

</div>

@endsection