 <div class="modal fade" id="cmpDeleteModal" tabindex="-1" aria-hidden="true">
     <div class="modal-dialog modal-dialog-centered modal-sm">
         <div class="modal-content">
             <div class="modal-header">
                 <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
             </div>
             <form action="{{ route('admin.campaigns.delete', $campaign->id) }}" method="POST">
                 <div class="modal-body text-center">
                     @csrf
                     <i class="bx bx-error-circle text-danger" style="font-size: 3rem;"></i>
                     <h5 class="mt-3 fw-bold">Are you sure?</h5>
                     <p class="mb-0 text-muted">This action <strong>cannot</strong> be undone.</p>
                 </div>
                 <div class="modal-footer d-flex justify-content-between">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        <i class="bx bx-x me-1"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-danger">
                        <i class="bx bx-trash me-1"></i>Yes, Delete
                    </button>
                </div>
             </form>
         </div>
     </div>
 </div>
