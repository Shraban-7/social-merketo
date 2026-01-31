  <div class="modal fade" id="cmpCompleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.campaigns.complete', $campaign->id) }}" method="POST">
                    <div class="modal-body text-center">
                        @csrf
                        <i class="bx bx-info-circle text-warning" style="font-size: 2rem;"></i>
                        <p class="mt-2">Are you sure you want to mark this campaign as complete?</p>
                    </div>
                    <div class="modal-footer d-flex justify-content-between">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            Close
                        </button>
                        <button type="submit" class="btn btn-success"><i class="bx bx-check me-1"></i>Yes, Complete</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
