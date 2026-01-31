@extends('admin.layouts.app')
@section('title', 'Publishers')
@section('content')

    <div class="d-flex justify-content-between align-items-end mb-3">
        <h4 class="fw-bold mb-0"><span class="fw-normal">Publishers</h4>
        <div>
            <a class="btn btn-success btn-sm me-2" href="{{ route('admin.publishers.create') }}">
                <i class="bx bx-plus"></i> Add New
            </a>
            <button class="btn btn-primary btn-sm" type="button" data-bs-toggle="offcanvas" data-bs-target="#publishersFilter"
                aria-controls="publishersFilter">
                <i class="bx bx-filter-alt"></i> Filter
            </button>
        </div>
    </div>

    <div class="table-responsive text-nowrap">
        <table class="table table-bordered bg-white">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Status</th>
                    <th>Registered At</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td><x-table-user :user="$user" /></td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->phone }}</td>
                        <td>
                            <span class="badge bg-label-primary me-1">Active</span>
                        </td>
                        <td>{{ $user->created_at->format('d M y') }}</td>
                        <td>
                            <div>
                                <a class="btn btn-light btn-sm border"
                                    href="{{ route('admin.publishers.edit', $user->username) }}">
                                    <i class="bx bx-edit"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $users->links() }}

    <!-- Filter Offcanvas -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="publishersFilter" aria-labelledby="publishersFilterLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="publishersFilterLabel">Filter Publishers</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <form action="{{ route('admin.publishers.index') }}" method="GET">
                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ request('name') }}">
                </div>
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username"
                        value="{{ request('username') }}">
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="{{ request('email') }}">
                </div>
                <div class="mb-3">
                    <label for="phone" class="form-label">Phone</label>
                    <input type="text" class="form-control" id="phone" name="phone"
                        value="{{ request('phone') }}">
                </div>
                <div class="row g-1">
                    <div class="col-md-6">
                        <button class="btn btn-primary w-100" type="submit">Filter</button>
                    </div>
                    <div class="col-md-6">
                        <a href="{{ route('admin.publishers.index') }}" class="btn btn-outline-secondary w-100">Clear</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

@endsection
