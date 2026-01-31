<!-- Publisher Selection Modal -->
<div class="modal fade" id="publisherAddModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="false">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5">Add Publishers</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-1">
                <input type="text" class="form-control w-100 mb-2" id="pSearchInput" placeholder="Search..."
                    onkeyup="searchPublisher()">
                <ul class="list-group" id="publisherList">

                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="submitAddPublishersForm">Add
                    Selected</button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        window.searchPublisher = function() {
            const input = document.getElementById("pSearchInput").value.toLowerCase().trim();
            document.querySelectorAll("#publisherList .list-group-item").forEach(item => {
                const userName = item.querySelector(".pname").textContent.toLowerCase();
                item.style.display = userName.includes(input) ? "" : "none";
            });
        };
    });
</script>
