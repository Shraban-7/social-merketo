<div class="modal fade" id="ageGroupEditModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title">Edit Age Groups</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.campaigns.ageGroup', $campaign->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    @foreach ($campaign->age_groups as $age)
                    <div class="col-12 mb-3">
                        <label>Age: {{ $age->from }} {{ $age->to ? '- ' .$age->to : '+' }}</label>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="input-group">
                                    <span class="input-group-text">Male</span>
                                    <input type="text" class="form-control" name="males[{{$age->id}}][]" value="{{ $age->pivot->male }}">
                                    <span class="input-group-text">%</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="input-group">
                                    <span class="input-group-text">Female</span>
                                    <input type="text" class="form-control" name="females[{{$age->id}}][]" value="{{ $age->pivot->female }}">
                                    <span class="input-group-text">%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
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
