<?php

use App\Enums\PlatformType;

$platforms = [
    PlatformType::FACEBOOK->value,
    PlatformType::YOUTUBE->value,
];

?>

<div class="modal fade" id="createPageModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Create New Page/Channel</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="createPageForm" action="{{route('admin.channels.store')}}" method="POST" enctype="multipart/form-data">
                @csrf

                <input type="hidden" name="user_id" value="{{$user->id}}">

                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Page/Channel Name</label>
                            <input type="text" class="form-control" name="name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Followers</label>
                            <input type="number" class="form-control" name="followers_count" required>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Page/Channel Link</label>
                            <input type="text" class="form-control" name="link" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Choose Platform</label>
                            <select class="form-select" id="platformSelect" name="platform">
                                <option value="{{ PlatformType::YOUTUBE->value }}">
                                    {{ ucwords(strtolower(PlatformType::YOUTUBE->value)) }}
                                </option>
                                <option value="{{ PlatformType::FACEBOOK->value }}">
                                    {{ ucwords(strtolower(PlatformType::FACEBOOK->value)) }}
                                </option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3" id="managerAccountIdField" style="display: none;">
                            <label class="form-label">Manager Account</label>
                            <select id="managerAccountId" class="form-select" name="manager_account_id">
                                <option value="">Select Manager Account</option>
                                @foreach ($manager_accounts as $manager_account)
                                <option value="{{$manager_account->id}}">{{$manager_account->name}}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12 mb-3">
                            <x-image-input name="image" />
                            @error('image')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                </div>
                <div class="modal-footer d-flex justify-content-between">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Create Page</button>
                </div>
            </form>
        </div>
    </div>
</div>