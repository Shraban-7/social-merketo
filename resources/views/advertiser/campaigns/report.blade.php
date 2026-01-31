@extends('advertiser.layouts.app')
@section('title', 'Campaign Report')
@section('content')

@push('styles')
<link rel="stylesheet" href="{{ asset('advertiser/css/report.css') }}">
@endpush

<div class="row d-flex justify-content-start">
    <div class="col-md-8 col-xl-7">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h5 class="mb-0">Campaign Report</h5>
            @if($campaign->statusName != 'Pending')
            <a href="{{ route('campaigns.downloadCampaignReport', $campaign->id) }}" class="btn btn-primary btn-sm">
                <i class="bx bx-download me-1"></i>Download
            </a>
            @endif
        </div>
        <table class="table table-striped bg-white">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($campaign->report as $data)
                <tr>
                    <td>{{ $data['title'] }}</td>
                    <td>{{ $data['value'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection