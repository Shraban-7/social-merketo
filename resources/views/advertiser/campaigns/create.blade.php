@extends('advertiser.layouts.app')
@section('title', 'Create Campaign')
@section('content')
@push('styles')
<link rel="stylesheet" href="{{ asset('advertiser/css/campaignCreate.css') }}">
@endpush

<div class="d-flex justify-content-between align-items-end mb-3">
    <h4 class="fw-bold mb-0"><span class="fw-normal">Create Campaign</span></h4>
</div>

<form id="campaignForm" action="{{ route('advertiser.campaigns.store') }}" enctype="multipart/form-data" method="POST">
    @csrf
    <div class="card">
        <div class="card-title"></div>
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <div class="mb-3">
                        <label for="name" class="form-label">Campaign Name</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                </div>
                <div class="col-12 col-md-6 mb-3">
                    <label for="start_date" class="form-label">Start Date</label>
                    <div class="input-group date cursor-pointer" id="datepicker">
                        <span class="input-group-text bg-light border-end-0 rounded-start">
                            <i class="bx bx-calendar"></i>
                        </span>
                        <input type="text" class="form-control border-start-0 rounded-end" id="start_date"
                            name="start_date" required />
                    </div>
                </div>
                <div class="col-12 col-md-6 mb-3">
                    <label for="end_date" class="form-label">End Date</label>
                    <div class="input-group date cursor-pointer" id="datepicker">
                        <span class="input-group-text bg-light border-end-0 rounded-start">
                            <i class="bx bx-calendar"></i>
                        </span>
                        <input type="text" class="form-control border-start-0 rounded-end" id="start_date"
                            name="end_date" required />
                    </div>
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label fw-bold">Select Category</label>
                    <select name="category_ids[]" class="form-select select2" id="category-list" multiple>
                        <option value="all">All</option>
                        @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 mb-3">
                    <label for="package_id" class="form-label">Package</label>
                    <select class="form-select" name="package_id" id="package_id">
                        <option value="">Select a Package</option>
                        @foreach ($packages as $package)
                        <?php
                            $feaures = $package->feature_list ?? [];
                            $feauresHtml = "";
                            foreach($feaures as $feature) {
                                $feauresHtml .= "* {$feature}</br>";
                            }
                        ?>
                        <option value="{{ $package->id }}" data-name="{{ $package->slug }}"
                            data-publisher="{{ $package->publishers_visible }}" data-budget="{{ $package->price }}"
                            data-target-views="{{ $package->target_views }}"
                            data-features="{{ $feauresHtml }}"
                            data-duration="{{ $package->duration }}">
                            {{ $package->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 my-3 d-none" id="package-preview-area">
                    <div class="p-3 rounded border" style="background-color: #f5f5f9;">
                        <div class="d-flex justify-content-between">
                            <div>
                                Campaign Cost
                                <h5><span id="campaign-cost"></span> {{ CURRENCY_NAME }}</h5>
                            </div>
                            <div>
                                <h5>Duration <span id="campaign-duration"></span> Days</h5>
                            </div>
                        </div>
                        <h6 class="mb-1">Features:</h6>
                        <div id="package-features"></div>
                    </div>
                </div>

                <div class="col-md-6 mb-3 d-none">
                    <label for="budget" class="form-label">Budget</label>
                    <input type="text" class="form-control" name="budget" id="budget" readonly>
                </div>
                <div class="col-md-6 mb-3 d-none">
                    <label for="target_views" class="form-label">Views</label>
                    <input type="text" class="form-control" name="target_views" id="target_views" readonly>
                </div>

                <div class="col-12 mb-3">
                    <label for="description" class="form-label">Description (Optional)</label>
                    <textarea class="form-control" name="description" id="description" placeholder="Your requirements (if any)"
                        style="height: 100px"></textarea>
                </div>

                <div class="col-12 mb-3">
                    <label for="negative_keywords" class="form-label">Negative Keywords (Optional)</label>
                    <input type="text" name="negative_keywords" id="negative_keywords" class="form-control"
                        placeholder="e.g keyword1, keyword2">
                </div>

                <div class="col-12">
                    <div id="drag-and-drop-area" class="text-center p-3 border border-primary rounded bg-light">
                        <i class="bx bx-folder-plus mb-3 text-primary" style="font-size: 3rem;"></i>
                        <p class="mb-3 text-muted">Select file from device</p>
                        <input type="file" id="file-input" name="medias[]" multiple hidden />
                        <button type="button" class="btn btn-outline-primary" id="browse-files">Browse</button>
                    </div>
                    <div id="file-list" class="mt-3"></div>
                </div>
            </div>

            <div class="col-12 mb-3" id="publisherSection" style="display: none;">
                <label for="select" class="">Select Publisher</label>
                <button type="button" class="form-select text-start" data-bs-toggle="modal"
                    data-bs-target="#publisherAddModal">
                    Select Publishers
                </button>

                <div id="selectedPublishersList" class="mt-2">
                    <div class="text-muted small">No publishers selected</div>
                </div>

                <input type="hidden" id="selectedPublisher" name="publisher_ids[]">
            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Create Campaign</button>
            </div>
        </div>
    </div>
</form>

<!-- Modals -->
@include('includes.advertiser.campaign.publisherAddModal')
@include('includes.advertiser.campaign.imageUploadModal')

@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#category-list').on("select2:select", function(e) {
            var selectedValue = e.params.data.id;
            if (selectedValue === 'all') {
                $("#category-list > option:not([value='all'])").prop("selected", true);
                $("#category-list > option[value='all']").prop("selected", false);
                $("#category-list").trigger("change");
            }
        });
    });
</script>

<script>
    $(document).ready(function() {
        let selectedPublishers = new Map();
        let selectedPublisherBefore = [];

        function getPublisher() {
            let selectedCategories = [];
            $("#category-list option:selected").each(function() {
                selectedCategories.push($(this).val());
            });

            if (selectedCategories.length === 0) {
                $("#publisherList").html("");
                return;
            }

            $.ajax({
                type: "GET",
                url: "{{ route('advertiser.campaigns.loadCategoryPublisher') }}",
                data: {
                    category_ids: selectedCategories
                },
                dataType: "json",
                success: function(response) {
                    let publishers = response.publishers;
                    let html = "";

                    if (publishers.length > 0) {
                        publishers.forEach(function(publisher) {
                            let isChecked = (selectedPublishers.has(publisher.id) ||
                                    selectedPublisherBefore.includes(String(publisher.id))
                                ) ?
                                "checked" : "";
                            html += `
                            <li class="list-group-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-flex">
                                        <img src="${publisher.avatar}" class="rounded-circle" width="40" height="40" alt="Avatar">
                                        <div class="ms-2">
                                            <span class="fw-bold small pname">${publisher.name}</span>
                                            <div class="small">${publisher.categories.join(', ')}</div>
                                        </div>
                                    </div>
                                    <input type="checkbox" value="${publisher.id}" class="form-check-input publisher-checkbox"
                                        data-avatar="${publisher.avatar}" data-name="${publisher.name}" ${isChecked}>
                                </div>
                            </li>`;
                        });
                    } else {
                        html = `<li class="list-group-item text-muted">No publishers found</li>`;
                    }

                    $("#publisherList").html(html);

                    $(".publisher-checkbox").on("change", function() {
                        updateSelectedPublishers();
                    });
                },
                error: function(xhr) {
                    // console.log("Error fetching publishers", xhr);
                }
            });
        }

        function updateSelectedPublishers() {
            selectedPublishers.clear();

            $(".publisher-checkbox:checked").each(function() {
                selectedPublishers.set($(this).val(), {
                    name: $(this).attr("data-name"),
                    avatar: $(this).attr("data-avatar")
                });
            });

            selectedPublisherBefore = Array.from(selectedPublishers.keys());
            updateSelectedPublishersDisplay();
        }

        function updateSelectedPublishersDisplay() {
            const selectedPublishersList = $("#selectedPublishersList");
            const selectedPublisherInput = $("#selectedPublisher");

            selectedPublishersList.html("");

            if (selectedPublishers.size === 0) {
                selectedPublishersList.html('<div class="text-muted small">No publishers selected</div>');
            } else {
                selectedPublishers.forEach((data, id) => {
                    let publisherStack = `
                    <div class="position-relative d-inline-block me-2 mt-2">
                        <div class="position-relative d-inline-block">
                            <img src="${data.avatar}" class="rounded-circle border border-primary" width="40" height="40">
                            <button type="button" class="btn-close position-absolute top-0 start-100 translate-middle bg-white p-1 rounded-circle"
                                style="width: 16px; height: 16px; font-size: 10px;"
                                aria-label="Remove" data-id="${id}">
                            </button>
                        </div>
                    </div>`;

                    selectedPublishersList.append(publisherStack);
                });

                selectedPublishersList.find("button").on("click", function() {
                    let publisherId = $(this).data("id");
                    selectedPublishers.delete(publisherId);
                    updateSelectedPublishersDisplay();
                    getPublisher();
                });
            }

            selectedPublisherInput.val(Array.from(selectedPublishers.keys()).join(","));
        }

        $("#category-list").on("change", function() {
            getPublisher();
        });

        $(document).on("change", ".publisher-checkbox", function() {
            updateSelectedPublishers();
        });

        $("#submitAddPublishersForm").on("click", function() {
            $(".publisher-checkbox:checked").each(function() {
                const publisherId = $(this).val();
                if (!selectedPublishers.has(publisherId)) {
                    selectedPublishers.set(publisherId, {
                        name: $(this).attr("data-name"),
                        avatar: $(this).attr("data-avatar")
                    });
                }
            });

            updateSelectedPublishersDisplay();
            $("#publisherAddModal").modal("hide");
        });
    });
</script>
<script>
    $(document).ready(function() {
        $('#category-list').select2({
            placeholder: "Choose Category",
            allowClear: true,
            width: "100%"
        });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const packageSelect = document.getElementById('package_id');
        const budgetInput = document.getElementById('budget');
        const targetViewsInput = document.getElementById('target_views');

        packageSelect.addEventListener('change', function() {
            const selectedOption = packageSelect.options[packageSelect.selectedIndex];
            const budget = selectedOption.getAttribute('data-budget');
            const targetViews = selectedOption.getAttribute('data-target-views');

            $('#campaign-cost').text(budget);
            $('#campaign-duration').text(selectedOption.getAttribute('data-duration'));
            $('#package-features').html(selectedOption.getAttribute('data-features'));

            $('#package-preview-area').removeClass('d-none');

            budgetInput.value = budget || '';
            targetViewsInput.value = targetViews || '';
        });
    });
</script>

<script>
    $(document).ready(function() {
        let $packageSelect = $('#package_id');
        let $publisherSection = $('#publisherSection');

        function togglePublisherSection() {
            let $selectedOption = $packageSelect.find(':selected');
            let publisher = $selectedOption.data('publisher');

            if (!$packageSelect.val() || !publisher) {
                $publisherSection.hide();
            } else {
                $publisherSection.show();
            }
        }

        $packageSelect.on('change', togglePublisherSection);

        togglePublisherSection();
    });
</script>

<script>
    flatpickr("#start_date", {
        dateFormat: "Y-m-d",
        allowInput: true,
        defaultDate: new Date(),
    });
    document.addEventListener('DOMContentLoaded', function() {
        const dropArea = document.getElementById('drag-and-drop-area');
        const fileInput = document.getElementById('file-input');
        const browseButton = document.getElementById('browse-files');
        const fileList = document.getElementById('file-list');
        let selectedFiles = [];

        dropArea.addEventListener('dragover', (event) => {
            event.preventDefault();
            dropArea.classList.add('border-info', 'bg-white');
        });

        dropArea.addEventListener('dragleave', () => {
            dropArea.classList.remove('border-info', 'bg-white');
        });

        dropArea.addEventListener('drop', (event) => {
            event.preventDefault();
            dropArea.classList.remove('border-info', 'bg-white');
            handleFiles(event.dataTransfer.files);
        });

        browseButton.addEventListener('click', () => {
            fileInput.click();
        });

        fileInput.addEventListener('change', (event) => {
            handleFiles(event.target.files);
        });

        function handleFiles(files) {
            for (const file of files) {
                selectedFiles.push(file);
            }
            updateFileList();
        }

        function updateFileList() {
            fileList.innerHTML = '';
            selectedFiles.forEach((file, index) => {
                const listItem = document.createElement('div');
                listItem.className =
                    'alert alert-secondary d-flex justify-content-between align-items-center py-1 px-2';
                listItem.innerHTML = `
                    <span>${file.name} (${(file.size / 1024).toFixed(2)} KB)</span>
                    <button class="btn btn-sm border-0" onclick="removeFile(${index})">
                        <i class="bx bx-x"></i>
                    </button>
                `;
                fileList.appendChild(listItem);
            });
        }

        window.removeFile = function(index) {
            selectedFiles.splice(index, 1);
            updateFileList();
        };
    });
</script>
@endpush