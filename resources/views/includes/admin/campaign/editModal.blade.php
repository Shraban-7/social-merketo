<div class="modal fade" id="cmpEditModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Update Campaign</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.campaigns.update', $campaign->id) }}" method="POST">
                <div class="modal-body">
                    @csrf
                    <input type="hidden" name="status" value="1">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Start Date</label>
                            <input type="date" class="form-control" name="start_date"
                                value="{{ old('start_date', optional($campaign->start_date)->format('Y-m-d')) }}"
                                required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>End Date</label>
                            <input type="date" class="form-control" name="end_date"
                                value="{{ old('end_date', optional($campaign->end_date)->format('Y-m-d')) }}" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>CPV</label>
                            <div class="input-group">
                                <input type="text" class="form-control" name="cpv" id="cpv"
                                    value="{{ $campaign->cpv }}" required>
                                <span class="input-group-text bg-light">BDT</span>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>CPV Type</label>
                            <select name="cpv_type" class="form-select" required>
                                <option value="views" {{ $campaign->cpv_type == 'views' ? 'selected' : '' }}>Views
                                </option>
                                <option value="fifteen_seconds_views"
                                    {{ $campaign->cpv_type == 'fifteen_seconds_views' ? 'selected' : '' }}>15s Views
                                </option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Target Views</label>
                            <input type="number" class="form-control" name="target_views" id="target_views"
                                value="{{ $campaign->target_views }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Total Cost</label>
                            <input type="text" class="form-control" id="total_cost" name="price"
                                value="{{ $campaign->price }}" disabled>
                            <input type="hidden" class="form-control" id="total_cost_val" name="price"
                                value="{{ $campaign->price }}" >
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
