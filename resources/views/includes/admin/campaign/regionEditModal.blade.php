<div class="modal fade" id="regionEditModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Regional Data</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.campaigns.campaignRegion', $campaign->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        @foreach ($regions as $region)
                            <div class="col-md-6 mb-3">
                                <label for="region-{{ $region->id }}" class="form-label">{{ $region->name }}</label>
                                <div class="input-group">
                                    <input type="number" class="form-control" id="region-{{ $region->id }}"
                                        name="regions[{{ $region->id }}]"
                                        value="{{ $campaign->regions->find($region->id)->pivot->value ?? 0 }}"
                                        min="0">
                                </div>
                            </div>
                        @endforeach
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
