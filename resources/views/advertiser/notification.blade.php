@extends('advertiser.layouts.app')
@section('title', 'Notifications')
@section('content')
    <div class="row d-flex justify-content-center">
        <div class="col-md-8">
            <h4 class="fw-bold mb-3"><span class="fw-normal">Notifications</span></h4>
            <ul class="list-group bg-white mb-3">
                @foreach ($notifications as $notification)
                    <li class="list-group-item">
                        <div class="d-flex justify-content-between">
                            <h5 class="mb-1">{{ $notification->title }}</h5>
                            <small>{{ \Carbon\Carbon::parse($notification->created_at)->diffForHumans() }}</small>
                        </div>
                        <small class="mb-1">{{ $notification->body }}</small>
                    </li>
                @endforeach
            </ul>
            {{ $notifications->links('pagination::bootstrap-4') }}
        </div>
    </div>
@endsection
