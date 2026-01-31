@extends('admin.layouts.app')
@section('title', 'Facebook Manager Accounts')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-2">
    <div>
        <h4 class="fw-bold mb-0"><span class="fw-normal">Facebook Manager Accounts</h4>
        <a href="javascript:void(0)" class="link-primary small" data-bs-toggle="modal" data-bs-target="#tokenGuideModal">What is App ID & App Secret?</a>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
        <i class="bx bx-plus"></i> Add New
    </button>
</div>
<div class="table-responsive text-nowrap">
    <table class="table table-bordered bg-white">
        <thead>
            <tr>
                <th>Name</th>
                <th>Channels</th>
                <th>FB App ID</th>
                <th>FB App Secret</th>
                <th>Updated At</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($accounts as $account)
            <tr>
                <td>
                    <b>{{ $account->name }}</b> <br>
                    <small>{{ $account->note }}</small>
                </td>
                <td>{{ $account->channels_count }}</td>
                <td>{{ $account->facebook_app_id }}</td>
                <td>{{ str_mask($account->facebook_app_secret, '*', 4) }}</td>
                <td>{{ $account->updated_at->format('d/m/Y h:i A') }}</td>
                <td>
                    <div class="d-flex">
                        <button class="btn btn-light btn-sm border" data-bs-toggle="modal" data-bs-target="#editModal{{$account->id}}">
                            <i class="bx bx-edit"></i> Edit
                        </button>
                    </div>
                </td>
            </tr>
            <div class="modal fade" id="editModal{{$account->id}}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5">Edit Section</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ route('admin.facebookManagerAccounts.update', $account->id ) }}" method="post">
                            @CSRF
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-12 mb-3">
                                        <label class="form-label">Name</label>
                                        <input type="text" class="form-control" name="name" value="{{ $account->name }}" placeholder="Enter Name" required>
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label class="form-label">Note (optional)</label>
                                        <input type="text" class="form-control" name="note" value="{{ $account->note }}">
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label>Facebook App ID</label>
                                        <input type="text" class="form-control" name="facebook_app_id" value="{{ $account->facebook_app_id }}">
                                    </div>
                                    <div class="col-12">
                                        <label>Facebook App Secret</label>
                                        <input type="text" class="form-control" name="facebook_app_secret" value="{{ $account->facebook_app_secret }}">
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                                    Close
                                </button>
                                <button type="submit" class="btn btn-primary">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </tbody>
    </table>
</div>

<div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Account</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.facebookManagerAccounts.store') }}" method="post">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12 mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" class="form-control" name="name" placeholder="Enter Name" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Note (optional)</label>
                            <input type="text" class="form-control" name="note">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        Close
                    </button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<x-fb_app_id_modal />

@endsection