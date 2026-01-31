<div class="modal fade" id="publishersModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5">Publishers</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-1">
                <ul class="list-group">
                    @foreach ($selected_publishers as $publisher)
                    <li class="list-group-item">
                        <div class="d-flex align-items-center">
                            <x-avatar :src="$publisher->avatar" />
                            <span class="fw-bold ms-2 h5 mb-0">{{ $publisher->name }}</span>
                        </div>
                    </li>
                    @endforeach
                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>