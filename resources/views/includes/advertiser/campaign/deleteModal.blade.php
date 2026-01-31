<div class="modal fade" id="cmpDeleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-header border-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('advertiser.campaigns.delete', $campaign->id) }}" method="POST">
                @csrf
                <div class="modal-body text-center">
                    <i class="bx bx-error-circle text-danger" style="font-size: 3.5rem;"></i>
                    <h5 class="mt-3 fw-bold text-danger">Are you sure?</h5>
                    <p class="fw-semibold text-dark">You are about to delete this campaign.</p>
                    <p class="text-muted mb-0">
                        This action <strong class="text-danger">cannot</strong> be undone.
                        Once deleted, all related data will be permanently removed.
                    </p>
                </div>
                <div class="modal-footer d-flex justify-content-between border-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        <i class="bx bx-x me-1"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-danger">
                        <i class="bx bx-trash me-1"></i> Yes, Delete
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
