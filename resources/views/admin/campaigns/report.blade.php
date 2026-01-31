@extends('admin.layouts.app')
@section('title', 'Campaign Report')
@section('content')

    <div>
        <div class="d-flex justify-content-between mb-2">
            <h5 class="mb-0">Campaign Report</h5>
            <a href="{{ route('campaigns.downloadCampaignReport', $campaign->id) }}" class="btn btn-dark btn-sm">Download</a>
        </div>
        <table class="table table-bordered table-striped bg-white">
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

@endsection
