<div class="modal fade" id="publisherAddModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5">Add Publishers</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-1">
                <form id="addPublishersForm" method="POST"
                    action="{{ route('admin.campaigns.addPublisher', $campaign->id) }}">
                    @csrf
                    <input type="text" class="form-control w-100 mb-2" id="pSearchInput" placeholder="Search..."
                        onkeyup="searchPublisher()">
                    <ul class="list-group" id="publisherList">
                        @foreach ($publishers as $publisher)
                            <?php
                            $isSelected = $selected_publishers->contains('id', $publisher->id);
                            ?>
                            <li class="list-group-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-flex">
                                        <x-avatar :src="$publisher->avatar" />
                                        <div class="ms-2">
                                            <a href="{{ route('admin.users.show', $publisher->username) }}"
                                                class="fw-bold link-primary small pname">
                                                {{ $publisher->name }}
                                            </a>
                                            <div class="small">
                                                @foreach ($publisher->categories as $category)
                                                    {{ $category->name }}@if (!$loop->last)
                                                        ,
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                    <input type="checkbox" name="publisher_ids[]" value="{{ $publisher->id }}"
                                        class="form-check-input" {{ $isSelected ? 'checked' : '' }}>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="submitAddPublishersForm">Add Selected</button>
            </div>
        </div>
    </div>
</div>

<script>
    function searchPublisher() {
        const input = document.getElementById('pSearchInput').value.toLowerCase().trim();
        const listItems = document.querySelectorAll('#publisherList .list-group-item');
        listItems.forEach(item => {
            const userName = item.querySelector('.pname').textContent.toLowerCase();
            if (!input || userName.includes(input)) {
                item.style.display = '';
            } else {
                item.style.display = 'none';
            }
        });
    }

    document.getElementById('submitAddPublishersForm').addEventListener('click', function () {
        const form = document.getElementById('addPublishersForm');
        form.submit();
    });
</script>
