@extends('admin.layouts.app')
@section('title', 'Content Categories')
@section('content')

<div class="d-flex justify-content-between align-items-end mb-3">
    <h4 class="fw-bold mb-0"><span class="fw-normal">Content Categories</h4>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal"><i class="bx bx-plus"></i> Add New</button>
</div>
<div class="table-responsive text-nowrap">
    <table class="table table-bordered bg-white">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($categories as $category)
            <tr>
                <td>{{ $category->id }}</td>
                <td>{{ $category->name }}</td>
                <td>
                    <x-status-badge :status="$category->statusName"/>
                </td>
                <td>
                    <div class="">
                        <button class="btn btn-light btn-sm border" data-bs-toggle="modal" data-bs-target="#editModal{{$category->id}}">
                            <i class="bx bx-edit"></i> Edit
                        </button>
                    </div>
                </td>
            </tr>
            <div class="modal fade" id="editModal{{$category->id}}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-sm modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5">Edit Category</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <form action="{{ route('admin.contentCategories.update', $category->id ) }}" method="post">
                            @CSRF
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-12 mb-3">
                                        <label class="form-label">Name</label>
                                        <input type="text" class="form-control" name="name" value="{{ $category->name }}" placeholder="Enter Name" required>
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label class="form-label" for="exampleRadios1"> Status </label>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="is_active" value="1"
                                                {{ ($category->is_active == 1) ? "checked" : "" }} >
                                            <label class="form-check-label"> Active </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="is_active" value="0"
                                                {{ ($category->is_active == 0) ? "checked" : "" }} >
                                            <label class="form-check-label"> Inactive </label>
                                        </div>
                                    </div>    
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                                    Close
                                </button>
                                <button type="submit" class="btn btn-primary">Update</button>
                            </div>
                        </form>
                        
                    </div>
                </div>
            </div>
            @endforeach
        </tbody>
    </table>
</div>

<div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.contentCategories.store')}}" method="post">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Enter Name">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        Close
                    </button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection