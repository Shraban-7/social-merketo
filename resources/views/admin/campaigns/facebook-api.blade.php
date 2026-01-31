@extends('admin.layouts.app')
@section('title', 'Facebook API')
@section('content')

<div class="d-flex justify-content-between align-items-end mb-3">
    <h4 class="fw-bold mb-0"><span class="fw-normal">Facebook Pages API</h4>
</div>

<div class="table-responsive text-nowrap">
    <table class="table table-bordered bg-white">
        <thead>
            <tr>
                <th>Facebook Page</th>
                <th>Manager Account</th>
                <th>Page Access Token</th>
                <th>Token Expiry</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($pages as $page)
            <tr>
                <td>
                    <a href="{{ $page->link }}" target="_blank">
                        {{ $page->name }}
                    </a>
                </td>
                <td>
                    <b>{{ $page->manager_account?->name }}</b><br>
                    <span class="small text-muted">{{ $page->manager_account?->note }}</span>
                </td>
                <td>
                    <small>
                        {{ Str::limit( $page->page_access_token, 30, '....') }}
                    </small>
                </td>
                <td>
                    {{ $page->token_expires_at?->diffForHumans() }}
                </td>
                <td>
                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#tokenModal{{$page->id}}">
                        <i class="bx bx-key me-1"></i>Update Token
                    </button>
                </td>
            </tr>

            <div class="modal fade" id="tokenModal{{$page->id}}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5">Submit Page Access Token</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="" method="POST">
                            @csrf
                            <input type="hidden" name="page_id" value="{{$page->id}}">
                            <div class="modal-body">
                                <textarea name="page_access_token" class="form-control" rows="5" required></textarea>
                            </div>
                            <div class="modal-footer">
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

@endsection