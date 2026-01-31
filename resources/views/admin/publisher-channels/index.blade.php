@extends('admin.layouts.app')
@section('title', 'Publisher Channels')
@section('content')

@php
use App\Enums\PlatformType;
@endphp

<div class="d-flex justify-content-between align-items-end mb-2">
    <h5 class="card-title mb-1">Publisher Channels</h5>
    <x-filter-button />
</div>

<div class="table-responsive text-nowrap d-none">
    <table class="table table-bordered bg-white">
        <thead>
            <tr>
                <th>Channel</th>
                <th>Publisher</th>
                <th>Created At</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($channels as $channel)
            <tr>
                <td class="fw-bold">
                    @if ($channel->platform == FACEBOOK)
                    <i class="menu-icon bx bxl-facebook text-primary"></i>
                    @else
                    <i class="menu-icon bx bxl-youtube text-danger"></i>
                    @endif
                    {{ $channel->name }}
                </td>
                <td><x-table-user :user="$channel->publisher" /></td>
                <td>{{ $channel->created_at->format('d/m/Y') }}</td>
                <td>
                    <div>
                        <button class="btn btn-light btn-sm border"><i class="bx bx-edit"></i></button>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{ $channels->links() }}

<div class="row">
    @foreach ($channels as $channel)
    <div class="col-md-6 col-xl-4 mb-3">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-3">
                        <img src="{{ $channel->publisher->avatar }}" alt="" height="64" width="64">
                    </div>
                    <div class="col-9">
                        <div class="d-flex mt-2">
                            <b class="me-1">{{ $channel->name }}</b>
                            @if ($channel->platform == PlatformType::FACEBOOK)
                            <i class="menu-icon bx bxl-facebook text-primary"></i>
                            @else
                            <i class="menu-icon bx bxl-youtube text-danger"></i>
                            @endif

                        </div>
                        <p class="mb-0"><span>@</span>{{ $channel->publisher->username }}</p>
                        <p class="mb-0 small">Joined: {{ $channel->created_at->format('d M Y') }}</p>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-4 text-center small">
                        Campaigns <br>
                        <span class="text-dark fw-bold">
                            {{ $campaignCounts->get($channel->publisher->id)->campaign_count ?? 0 }}
                        </span>

                    </div>
                    <div class="col-4 text-center small">
                        Contents <br>
                        <span class="text-dark fw-bold">
                            {{$channel->video_contents->count()}}
                        </span>
                    </div>
                    <div class="col-4 text-center small">
                        Views <br>
                        <span class="text-dark fw-bold">{{$channel->video_contents->sum('views')}}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<x-filter-offcanvas>
    <div class="row">
        <div class="col-12 mb-3">
            <label>Name</label>
            <input type="text" class="form-control" name="name" placeholder="Channel Name"
                value="{{ request()->name }}">
        </div>
        <div class="col-12 mb-3">
            <label>Publisher</label>
            <select name="publisher" class="form-select">
                <option value="">--Select Publisher--</option>
                @foreach ($publishers as $publisher)
                <option value="{{ $publisher->id }}"
                    {{ request('publisher') == $publisher->id ? 'selected' : '' }}>
                    {{ $publisher->name }}
                </option>
                @endforeach
            </select>
        </div>
    </div>
</x-filter-offcanvas>

@endsection