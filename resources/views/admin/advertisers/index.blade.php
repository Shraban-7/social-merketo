@extends('admin.layouts.app')
@section('title', 'Advertisers')
@section('content')
    <div class="d-flex justify-content-between align-items-end mb-3">
        <h4 class="fw-bold mb-0"><span class="fw-normal">Advertisers</h4>
            <div>
                <a class="btn btn-success btn-sm me-2" href="{{ route('admin.advertisers.create') }}">
                        <i class="bx bx-plus"></i> Add New
                    </a>
                <button class="btn btn-primary btn-sm" type="button" data-bs-toggle="offcanvas" data-bs-target="#advertisersFilter"
                        aria-controls="advertisersFilter">
                        <i class="bx bx-filter-alt"></i> Filter
                </button>
            </div>
    </div>

    <div class="table-responsive text-nowrap">
        <table class="table table-bordered bg-white">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Organization</th>
                    <th>Email | Phone</th>
                    <th>Status</th>
                    <th>Registered At</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td><x-table-user :user="$user" /></td>
                        <td>{{ $user->organization_name }}</td>
                        <td>
                            {{ $user->email }} <br>
                            {{ $user->phone }}
                        </td>
                        <td>
                            <span class="badge bg-label-primary me-1">Active</span>
                        </td>
                        <td>{{ $user->created_at->format('d M y') }}</td>
                        <td>
                            <div class="d-flex">
                                <a class="btn btn-light btn-sm border me-1"
                                    href="{{ route('admin.advertisers.edit', $user->username) }}">
                                    <i class="bx bx-edit"></i>
                                </a>
                                <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#advDeleteModal">
                                    <i class="bx bx-trash me-1"></i>
                                    Delete Account
                                </button>

                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="modal fade" id="advDeleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.advertisers.delete', $user->username) }}" method="POST">
                    @csrf
                    <div class="modal-body text-center">
                        <i class="bx bx-error-circle text-danger" style="font-size: 3.5rem;"></i>
                        <h5 class="mt-3 fw-bold text-danger">Are you sure?</h5>
                        <p class="fw-semibold text-dark">You are about to delete this account.</p>
                        <p class="text-muted mb-0">
                            This action cannot be undone. <br>
                            Once deleted, all related data will be permanently removed.
                        </p>
                    </div>
                    <div class="modal-footer d-flex justify-content-between border-0">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            <i class="bx bx-x me-1"></i> Cancel
                        </button>
                        <button type="submit" class="btn btn-danger">
                            <i class="bx bx-trash me-1"></i> Yes, Delete
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{ $users->links() }}

    <!-- Filter Offcanvas -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="advertisersFilter" aria-labelledby="advertisersFilterLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="publishersFilterLabel">Filter Advertisers</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <form action="{{ route('admin.advertisers.index') }}" method="GET">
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
                    <input type="email" class="form-control" id="email" name="email"
                        value="{{ request('email') }}">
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
                        <a href="{{ route('admin.advertisers.index') }}" class="btn btn-outline-secondary w-100">Clear</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

@endsection
