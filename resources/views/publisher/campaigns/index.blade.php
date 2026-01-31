@extends('admin.layouts.app')
@section('title', 'Campaigns')
@section('content')

    <div class="d-flex justify-content-between align-items-end mb-3">
        <h4 class="fw-bold mb-0"><span class="fw-normal">Campaigns</h4>
    </div>

    <div class="table-responsive text-nowrap">
        <table class="table table-bordered bg-white">
            <thead>
                <tr>
                    <th>Tracking ID</th>
                    <th>Name</th>
                    <th>Status</th>
                    <th>Start Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($campaigns as $campaign)
                    <tr>
                        <td>#{{ $campaign->tracking_id }}</td>
                        <td><span class="fw-bold">{{ $campaign->name }}</span></td>
                        <td>
                            @if ($campaign->status == \App\Models\Campaign::PENDING)
                                <span class="badge bg-warning">Pending</span>
                            @elseif ($campaign->status == \App\Models\Campaign::APPROVED)
                                <span class="badge bg-primary">Approved</span>
                            @elseif ($campaign->status == \App\Models\Campaign::RUNNING)
                                <span class="badge bg-success">Running</span>
                            @elseif ($campaign->status == \App\Models\Campaign::REJECTED)
                                <span class="badge bg-danger">Rejected</span>
                            @elseif ($campaign->status == \App\Models\Campaign::CANCELLED)
                                <span class="badge bg-danger">Cancelled</span>
                            @elseif ($campaign->status == \App\Models\Campaign::COMPLETED)
                                <span class="badge bg-light border text-dark">Completed</span>
                            @endif
                        </td>
                        <td>{{ $campaign->start_date }}</td>
                        <td>
                            <a href="{{ route('publisher.campaigns.show', $campaign->id) }}"
                                class="btn btn-primary btn-sm"><i class="bx bx-show"></i></a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

@endsection
