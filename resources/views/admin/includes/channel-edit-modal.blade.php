<?php

use App\Enums\PlatformType;

$platforms = [
    PlatformType::FACEBOOK->value,
    PlatformType::YOUTUBE->value,
];
$showManagerStyle = 'display:none';
if($channel->platform->value == PlatformType::FACEBOOK->value) {
    $showManagerStyle = '';
}

?>
<div class="modal fade" id="channelEditModal{{$channel->id}}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Page/Channel</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="createPageForm" action="{{ route('admin.pages.update', $channel->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Page/Channel Name</label>
                            <input type="text" class="form-control" name="name" value="{{ $channel->name }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Followers</label>
                            <input type="number" class="form-control" name="followers_count" value="{{ $channel->followers_count }}" required>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Page/Channel Link</label>
                            <input type="text" class="form-control" name="link" required value="{{ $channel->link }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Choose Platform</label>
                            <select class="form-select" name="platform">
                                @foreach ($platforms as $platform)
                                <option value="{{ $platform }}" {{ $channel->platform->value == $platform ? 'selected' : '' }}>
                                    {{ ucwords(strtolower($platform)) }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Manager Account (Optional)</label>
                            <select class="form-select" name="manager_account_id">
                                <option value="">Select Manager Account</option>
                                @foreach ($manager_accounts as $manager_account)
                                <option value="{{$manager_account->id}}" {{ $manager_account->id == $channel->manager_account_id ? 'selected' : '' }}>{{$manager_account->name}}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12">
                            <x-image-input name="image" />
                            @error('image')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                </div>
                <div class="modal-footer d-flex justify-content-between">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>