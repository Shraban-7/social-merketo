@extends('advertiser.layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="d-flex justify-content-between align-items-end mb-2">
    <h4 class="mb-0">Insights</h4>
</div>

<div class="row mb-2 g-2">
    @foreach ($widgets as $widget)
    @if($widget['title'] != 'Duration')
    <div class="col-6 col-xl-3 mb-1">
        <x-advertiser.widget-card :icon="$widget['icon']">
            <small class="mb-2">{{ $widget['title'] }}</small>
            <h5 class="mb-1 fw-bold">
                {{ $widget['value'] }}
            </h5>
            <small class="mb-0 small">{{ $widget['subtitle'] }}</small>
        </x-advertiser.widget-card>
    </div>
    @endif
    @endforeach
</div>

<div class="row">
    <div class="col-12 mb-1">
        <a href="{{ route('advertiser.campaigns.create') }}" class="text-decoration-none">
            <div class="card shadow-sm border-0 rounded-3 bg-primary text-white">
                <div class="card-body d-flex align-items-center justify-content-between p-3">
                    <div class="d-flex align-items-center">
                        <i class="bx bx-broadcast bx-sm fs-3 me-3"></i>
                        <div class="d-flex flex-column">
                            <h5 class="text-white mb-0">
                                Get started
                            </h5>
                            <small class="text-muted">Start a new campaign</small>
                        </div>
                    </div>
                    <i class="bx bx-plus bx-sm fs-3 me-3"></i>
                </div>
            </div>
        </a>
    </div>
</div>

@endsection