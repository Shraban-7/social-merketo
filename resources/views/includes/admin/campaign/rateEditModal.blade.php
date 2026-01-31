<div class="modal fade" id="rateEditModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title">Edit</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.campaigns.rateEdit', $campaign->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Hook Rate</label>
                        <input type="numeric" class="form-control" name="hook_rate"
                            value="{{ $campaign->hook_rate }}">
                    </div>
                    <div class="mb-3">
                        <label>Hold Rate</label>
                        <input type="numeric" class="form-control" name="hold_rate"
                            value="{{ $campaign->hold_rate }}">
                    </div>
                    <div class="mb-3">
                        <label>VCR</label>
                        <input type="numeric" class="form-control" name="vcr"
                            value="{{ $campaign->vcr }}">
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
