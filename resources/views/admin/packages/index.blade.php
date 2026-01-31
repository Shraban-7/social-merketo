@extends('admin.layouts.app')
@section('title', 'Packages')
@section('content')

<div class="d-flex justify-content-between align-items-end mb-3">
    <h4 class="fw-bold mb-0"><span class="fw-normal">Packages</h4>
    <a class="btn btn-primary" href="{{ route('admin.packages.create') }}"><i class="bx bx-plus"></i> Add New</a>
</div>
<div class="table-responsive text-nowrap">
    <table class="table table-bordered bg-white">
        <thead>
            <tr>
                <th>Name</th>
                <th>Price</th>
                <th>Target Views</th>
                <th>Features</th>
                <th>Duration</th>
                <th>See Publishers</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($packages as $package)
            <tr>
                <td><span class="fw-bold">{{ $package->name }}</span></td>
                <td><span class="fw-bold">{{ CURRENCY_SYMBOL }}{{ $package->price }}</span></td>
                <td>{{ $package->target_views }}</td>
                <td>
                    <small>
                        @foreach ($package->featureList as $feature)
                        <span>* {{ $feature }}</span> <br>
                        @endforeach
                    </small>
                </td>
                <td>{{ $package->duration }} Days</td>
                <td>{{ $package->publishers_visible == 1 ? 'Yes' : 'No' }}</td>
                <td>
                    <x-status-badge :status="$package->statusName" />
                </td>
                <td>
                    <a class="btn btn-light btn-sm border" href="{{ route('admin.packages.edit', $package->id) }}"><i class="bx bx-edit"></i> Edit</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection