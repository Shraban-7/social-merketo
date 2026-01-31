<div class="modal fade" id="approvalModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Approval</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.campaigns.approve', $campaign->id) }}" method="POST">
                <div class="modal-body">
                    @csrf
                    <input type="hidden" name="status" value="1">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Start Date</label>
                            <input type="date" class="form-control" name="start_date" value="{{ $campaign->start_date->format('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>End Date</label>
                            <input type="date" class="form-control" name="end_date" value="{{ $campaign->end_date?->format('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Cost Per View (CPV)</label>
                            <div class="input-group">
                                <input type="text" class="form-control" name="cpv" id="cpv1" required>
                                <span class="input-group-text bg-light">BDT</span>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>CPV Type</label>
                            <select name="cpv_type" class="form-select" required>
                                <option value="views">Views</option>
                                <option value="fifteen_seconds_views">15s Views</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Target Views</label>
                            <input type="number" class="form-control" name="target_views" value="{{ $campaign->target_views }}" id="target_views1"
                                required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Total Cost</label>
                            <input type="text" class="form-control" id="total_cost1"  disabled>
                            <input type="hidden" name="price" id="total_cost_val1">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        Close
                    </button>
                    <button type="submit" class="btn btn-success"><i class="bx bx-check me-1"></i>Approve</button>
                </div>
            </form>
        </div>
    </div>
</div>
