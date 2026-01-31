<div class="modal fade" id="rejectedModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.campaigns.reject', $campaign->id) }}" method="POST">
                <div class="modal-body">
                    @csrf
                    <div class="text-center">
                        <strong>
                            Are you sure?
                        </strong>
                        <p>
                            Do you want to reject this campaign
                        </p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        Close
                    </button>
                    <button type="submit" class="btn btn-danger"><i class="bx bx-check me-1"></i>Reject</button>
                </div>
            </form>
        </div>
    </div>
</div>
