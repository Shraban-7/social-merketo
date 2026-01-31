@extends('admin.layouts.app')
@section('title', 'Facebook Pages')
@section('content')

    <div class="d-flex justify-content-between align-items-center mb-2">
        <h5 class="mb-0">Facebook Pages</h5>
        <button class="btn btn-primary btn-sm" type="button" data-bs-toggle="offcanvas" data-bs-target="#pagesFilter"
            aria-controls="pagesFilter">
            <i class="bx bx-filter-alt"></i> Filter
        </button>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered bg-white">
            <thead>
                <tr>
                    <th>Page Name</th>
                    <th>Manager</th>
                    <th>Token Status</th>
                    <th>Token Updated At</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pages as $page)
                    <tr>
                        <td><b>{{ $page->name }}</b></td>
                        <td>
                            {{ $page->manager_account->name ?? '(no manager)' }}
                        </td>
                        <td>
                            @if ($page->tokenExpired)
                                <span class="badge bg-danger">Expired
                                    <!-- {{ $page->token_expires_at ? $page->token_expires_at->diffForHumans() : '' }} -->
                                </span>
                            @else
                                <span class="badge bg-success">Active</span>
                            @endif
                        </td>
                        <td>{{ $page->token_updated_at ? $page->token_updated_at->format('d/m/y h:i A') : '' }}</td>
                        <td>
                            <button class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                data-bs-target="#tokenModal{{ $page->id }}">
                                <i class="bx bx-key"></i> Update
                            </button>
                        </td>
                    </tr>

                    <div class="modal fade" id="tokenModal{{ $page->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5">Page Access Token</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <form action="{{ route('admin.pages.updateToken', $page->id) }}" method="POST">
                                    @csrf
                                    <div class="modal-body py-2">
                                        <textarea name="page_access_token" class="form-control" rows="3" required></textarea>
                                    </div>
                                    <div class="modal-footer py-2">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-primary">Submit</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $pages->links() }}

    <!-- Filter Offcanvas -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="pagesFilter" aria-labelledby="pagesFilterLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="pagesFilterLabel">Filter Pages</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <form action="{{ route('admin.pages.index') }}" method="GET">
                <div class="mb-3">
                    <label for="page_name" class="form-label">Page Name</label>
                    <input type="text" class="form-control" id="page_name" name="name"
                        value="{{ request('name') }}">
                </div>
                <div class="row g-1">
                    <div class="col-md-6">
                        <button class="btn btn-primary w-100" type="submit">Filter</button>
                    </div>
                    <div class="col-md-6">
                        <a href="{{ route('admin.pages.index') }}" class="btn btn-outline-secondary w-100">Clear</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

@endsection
