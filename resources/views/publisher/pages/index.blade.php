@extends('admin.layouts.app')
@section('title', 'Facebook Pages')
@section('content')


<div class="d-flex justify-content-between align-items-center mb-2">
    <h5 class="mb-0">Facebook Pages</h5>
    <a href="{{ route('publisher.tutorials') }}" class="btn btn-primary btn-sm" target="_blank">See Tutorial</a>
</div>

<div class="table-responsive">
    <table class="table table-bordered bg-white">
        <thead>
            <tr>
                <th>Page Name</th>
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
                    @if($page->tokenExpired)
                    <span class="badge bg-danger">Expired</span>
                    @else
                    <span class="badge bg-success">Active</span>
                    @endif
                </td>
                <td>{{ $page->token_updated_at ? $page->token_updated_at->format('d/m/y h:i A') : '' }}</td>
                <td>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#tokenModal{{$page->id}}">
                        <i class="bx bx-key"></i> Update
                    </button>
                </td>
            </tr>


            <div class="modal fade" id="tokenModal{{$page->id}}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5">Page Access Token</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ route('publisher.pages.updateToken', $page->id) }}" method="POST">
                            @csrf
                            <div class="modal-body py-2">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label>Facebook App ID</label>
                                        <input type="text" class="form-control" name="facebook_app_id" value="{{ $page->facebook_app_id }}" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label>Facebook App Secret</label>
                                        <input type="text" class="form-control" name="facebook_app_secret" value="{{ $page->facebook_app_secret }}" required>
                                    </div>
                                </div>
                                <label>Page Access Token</label>
                                <textarea name="page_access_token" class="form-control mb-3" rows="3" required></textarea>
                                <div class="d-flex justify-content-end">
                                    <a href="javascript:void(0)" class="link-primary" data-bs-toggle="modal" data-bs-target="#tokenGuideModal">What is App ID & App Secret?</a>
                                </div>
                            </div>
                            <div class="modal-footer py-2">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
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

<x-fb_app_id_modal />

@endsection