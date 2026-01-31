@extends('admin.layouts.app')
@section('title', 'Edit Package')
@section('content')

<?php
$features = json_decode($package->features);
?>

<div class="card mb-4 col-xl-6">
    <h5 class="card-header">Edit Package</h5>
    <div class="card-body">
        <form action="{{ route('admin.packages.update', $package->id) }}" method="post">
            @csrf
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" class="form-control" name="name" value="{{ old('name', $package->name) }}" placeholder="Package Name">
            </div>

            <div class="d-flex justify-content-between align-items-center mb-2">
                <span>Features</span>
                <button class="btn btn-primary btn-sm add_button" title="Add more field" type="button">
                    <i class="bx bx-plus"></i> Add
                </button>
            </div>

            <div class="feature_list mb-3">
                @foreach ($features as $feature)
                <div class="input-group mb-2">
                    <input type="text" class="form-control" name="features[]" value="{{ $feature }}">
                    <button class="btn btn-danger btn-sm remove_button" title="Remove field" type="button">
                        <i class="bx bx-minus"></i>
                    </button>
                </div>
                @endforeach
            </div>
            <div class="row">
                <div class="col-6 mb-3">
                    <label class="form-label">Price</label>
                    <div class="input-group">
                        <input type="number" class="form-control" name="price" value="{{ old('price', $package->price) }}" placeholder="Package Price">
                        <span class="input-group-text">BDT</span>
                    </div>
                </div>
                <div class="col-6 mb-3">
                    <label class="form-label">Duration</label>
                    <div class="input-group">
                        <input type="number" class="form-control" name="duration" value="{{ old('duration', $package->duration) }}" placeholder="Package duration">
                        <span class="input-group-text">Days</span>
                    </div>
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Target Views</label>
                    <input type="number" class="form-control" name="target_views" value="{{ old('target_views', $package->target_views) }}" placeholder="Target Views">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label mb-0"> Status </label>
                    <div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="is_active" value="1"
                                {{ $package->is_active == 1 ? 'checked' : '' }}>
                            <label class="form-check-label"> Active </label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="is_active" value="0"
                                {{ $package->is_active == 0 ? 'checked' : '' }}>
                            <label class="form-check-label"> Inactive </label>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label mb-0">Publishers Visibility</label>
                    <div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="publishers_visible" value="1"
                                {{ $package->publishers_visible == 1 ? 'checked' : '' }}>
                            <label class="form-check-label">On</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="publishers_visible" value="0"
                                {{ $package->publishers_visible == 0 ? 'checked' : '' }}>
                            <label class="form-check-label">Off</label>
                        </div>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Update Package</button>
        </form>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        var maxField = 10;
        var addButton = $('.add_button');
        var wrapper = $('.feature_list');
        var fieldHTML =
            '<div class="input-group mb-2"><input type="text" class="form-control" name="features[]" value="" ><button class="btn btn-danger btn-sm remove_button" title="Remove field" type="button"><i class="bx bx-minus"></i></button></div>';

        var x = "{{ count($features) }}";

        $(addButton).click(function() {
            if (x < maxField) {
                x++;
                $(wrapper).append(fieldHTML);
            } else {
                alert('A maximum of ' + maxField + ' fields are allowed to be added.');
            }
        });

        $(wrapper).on('click', '.remove_button', function(e) {
            e.preventDefault();
            $(this).parent('div').remove();
            x--;
        });
    });
</script>
@endpush

@endsection