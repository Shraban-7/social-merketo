@extends('admin.layouts.app')
@section('title', 'Contents')
@section('content')

<div class="d-flex justify-content-between align-items-end mb-2">
    <h5 class="card-title mb-1">Contents</h5>
    <x-filter-button />
</div>

<div class="row">
    @foreach ($contents as $content)
    <div class="col-6 col-md-4 col-xl-3 mb-2">
        <div class="card h-100">
            <img src="{{ $content->thumbnail }}" alt="thumbnail" class="card-img-top">
            <div class="card-body px-2 py-1 small h-100">
                <div class="d-flex justify-content-between text-muted mb-1" style="font-size: smaller;">
                    <span>#{{ $content->campaign->tracking_id }}</span>
                    <span>{{ $content->created_at->diffForHumans() }}</span>
                </div>
                <p class="mb-0 fw-bold">{{ $content->title }}</p>
            </div>
        </div>
    </div>
    @endforeach
</div>

<x-filter-offcanvas>
    <div class="row">
        <div class="col-12 mb-3">
            <label>Name</label>
            <input type="text" class="form-control" name="title" placeholder="Content title"
                value="{{ request()->title }}">
        </div>
        <div class="col-12 mb-3">
            <label>Link</label>
            <input type="text" class="form-control" name="link" placeholder="Content link"
                value="{{ request()->link }}">
        </div>
    </div>
</x-filter-offcanvas>

@endsection