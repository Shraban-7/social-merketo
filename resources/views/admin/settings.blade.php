@extends('admin.layouts.app')
@section('title', 'Settings')
@section('content')

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-2">Settings</h5>
                <p class="small mb-2">
                    Last Updated: {{ $settings->updated_at->diffForHumans() }}
                </p>
            </div>
            <div class="card-body">
                <form action="" method="POST">
                    @csrf
                    
                    <div class="row">
                       
                        <div class="col-12 mb-3">
                            <label>YouTube API Key</label>
                            <input type="text" class="form-control" name="youtube_api_key" value="{{ $settings->youtube_api_key }}" required>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <button type="submit" class="btn btn-primary" onclick="return confirm('Are you sure you want to update?')">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection