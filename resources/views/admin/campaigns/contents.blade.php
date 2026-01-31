@extends('admin.layouts.app')
@section('title', 'Contents')
@section('content')
    @push('styles')
        <link rel="stylesheet" href="{{ asset('admin/assets/vendor/libs/select2/select2.css') }}">

        <link rel="stylesheet" href="/admin/assets/vendor/libs/datatables/datatables.bootstrap5.css" />
        <link rel="stylesheet" href="/admin/assets/vendor/libs/datatables/responsive.bootstrap5.css" />
        <link rel="stylesheet" href="/admin/assets/vendor/libs/datatables/buttons.bootstrap5.css" />
    @endpush

    <div class="d-flex justify-content-between align-items-end mb-2">
        @if (request()->platform == 'facebook')
            <h5 class="card-title mb-1">Facebook Contents</h5>
        @elseif (request()->platform == 'youtube')
            <h5 class="card-title mb-1">Youtube Contents</h5>
        @else
            <h5 class="card-title mb-1">All Contents</h5>
        @endif
        <div class="d-flex">
            <button class="btn btn-success me-1 mb-1 btn-sm" type="button" data-bs-toggle="modal"
                data-bs-target="#addModal">
                <i class="bx bx-plus"></i> Add Content
            </button>
            <button class="btn btn-primary mb-1 me-1 btn-sm" type="button" data-bs-toggle="offcanvas"
                data-bs-target="#offcanvasRight" aria-controls="offcanvasRight">
                <i class="bx bx-filter"></i> Filter
            </button>
            <?php
            $platform = request()->platform;
            $sort = request()->sort;
            $params = '';
            if ($platform && $platform != '') {
                $params .= "platform={$platform}";
            }
            if ($sort && $sort != '') {
                if ($params != '') {
                    $params .= '&';
                }
                $params .= "sort={$sort}";
            }
            ?>
            <a target="_blank"
                href="{{ route('admin.campaigns.downloadReport', $campaign->id) }}{{ $params == '' ? '' : '?' . $params }}"
                class="btn btn-dark me-1 mb-1 btn-sm" type="button">
                <i class="bx bx-download"></i> Report
            </a>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Time</th>
                        <th>Title</th>
                        <th>Views</th>
                        <th>15s Views</th>
                        <th>Likes</th>
                        <th>Comments</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @foreach ($video_contents as $video)
                        <tr>
                            <td>{{ $video->created_at->format('d-m-y h:i A') }}</td>
                            <td class="small">
                                <a href="{{ $video->url }}" target="_blank">{{ $video->title }}</a><br>
                                <span class="text-muted">{{ $video->publisher_channel->name }}</span>
                            </td>
                            <td>{{ $video->views }}</td>
                            <td>{{ $video->fifteen_seconds_views }}</td>
                            <td>{{ $video->likes }}</td>
                            <td>{{ $video->comments }}</td>
                            <td>
                                @if ($video->status == 0)
                                    <div class="">
                                        <button class="btn btn-success" title="approve" data-id="{{ $video->id }}"
                                            data-bs-toggle="modal" data-bs-target="#approveModal">
                                            Approve
                                        </button>
                                    </div>
                                @else
                                    <div class="d-flex gap-3">
                                        <button class="btn btn-light btn-sm border" title="Edit" type="button"
                                            data-bs-toggle="modal" data-bs-target="#editModal"
                                            data-id="{{ $video->id }}" data-title="{{ $video->title }}"
                                            data-url="{{ $video->url }}" data-video-id="{{ $video->video_id }}"
                                            data-channel-id="{{ $video->publisher_channel->id }}"
                                            data-channel-name="{{ $video->publisher_channel->name }}"
                                            data-channel-platform="{{ $video->publisher_channel->platform }}"
                                            data-views="{{ $video->views }}"
                                            data-fifteen-seconds-views="{{ $video->fifteen_seconds_views }}"
                                            data-unique-views="{{ $video->unique_views }}"
                                            data-complete-views="{{ $video->complete_views }}"
                                            data-impressions="{{ $video->impressions }}" data-likes="{{ $video->likes }}"
                                            data-comments="{{ $video->comments }}">
                                            <i class="bx bx-edit"></i>
                                        </button>
                                        <button class="btn btn-light btn-sm border" title="Delete" data-bs-toggle="modal"
                                            data-bs-target="#deleteModal" data-id="{{ $video->id }}">
                                            <i class="bx bx-trash"></i>
                                        </button>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="table-responsive">
        <table id="contentTable" class="table d-none">
            <thead>
                <tr>
                    <th style="width: 40%;">Title</th>
                    <th>Views</th>
                    <th>15s Views</th>
                    <th>Likes</th>
                    <th>Comments</th>
                </tr>
            </thead>
            <tbody class="table-border-bottom-0">
                @foreach ($video_contents as $video)
                    <tr>
                        <td style="width: 40%; font-size: 12px;">{{ $video->title }}</td>
                        <td>{{ $video->views }}</td>
                        <td>{{ $video->fifteen_seconds_views }}</td>
                        <td>{{ $video->likes }}</td>
                        <td>{{ $video->comments }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <?php $reportFileName = $campaign->name . '_Content_Report_' . date('d_m_Y'); ?>

    <div class="modal fade" id="approveModal" tabindex="-1" aria-labelledby="approveModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="approveModalLabel">Approve Content</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to approve this content?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form action="{{ route('admin.campaigns.approveContents') }}" method="POST" id="approveForm">
                        @csrf
                        <input type="hidden" name="id" id="content_id">
                        <button type="submit" class="btn btn-success">Approve</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Content</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('admin.campaigns.addContents', $campaign->id) }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-6 mb-3">
                                <label for="select2Multiple">Channel / Page</label>
                                <select name="publisher_channel_id" id="select2Multiple" class="select2 form-select"
                                    placeholder="Select Page/Channel" required>
                                    <option></option>
                                    @foreach ($channels as $channel)
                                        <option value="{{ $channel->id }}" data-platform="{{ $channel->platform }}">
                                            {{ $channel->name }} |
                                            {{ $channel->platform }}
                                        </option>
                                    @endforeach
                                </select>
                                <input type="hidden" id="platformType" name="video_platform" value="">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Content Title</label>
                                <input type="text" class="form-control" name="title"
                                    placeholder="Paste facebook/youtube video title" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Content Link</label>
                                <input type="text" class="form-control" name="url"
                                    placeholder="Paste facebook/youtube video link" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Video id</label>
                                <input type="text" class="form-control" name="video_id"
                                    placeholder="Paste facebook/youtube video id" required>
                            </div>
                        </div>

                        <h6 class="mt-3 mb-2">Optional Fields</h6>
                        <div class="row">
                            <div class="mb-3 col-md-3">
                                <label>Views</label>
                                <input type="text" class="form-control" name="views">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label>15s Views</label>
                                <input type="text" class="form-control" name="fifteen_seconds_views">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label>Complete Views</label>
                                <input type="text" class="form-control" name="complete_views">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label>Unique Views</label>
                                <input type="text" class="form-control" name="unique_views">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label>Impressions</label>
                                <input type="text" class="form-control" name="impressions">
                            </div>
                            <div class="mb-3 col-md-3">
                                <label>Likes</label>
                                <input type="text" class="form-control" name="likes">
                            </div>
                            <div class="mb-3 col-md-3">
                                <label>Comments</label>
                                <input type="text" class="form-control" name="comments">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3 mb-3 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary w-100">Save Content</button>
                            </div>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>

    <div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Content</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('admin.campaigns.updateContents') }}" method="POST">
                        @csrf
                        <input type="hidden" name="id" value="">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label>Content Title</label>
                                <input type="text" class="form-control" name="title"
                                    placeholder="Paste facebook/youtube video title" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Content Link</label>
                                <input type="text" class="form-control" name="url"
                                    placeholder="Paste facebook/youtube video link" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Video ID</label>
                                <input type="text" class="form-control" name="video_id"
                                    placeholder="Paste facebook/youtube video ID" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label>Views</label>
                                <input type="text" class="form-control" name="views">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label>15s Views</label>
                                <input type="text" class="form-control" name="fifteen_seconds_views">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label>Unique Views</label>
                                <input type="text" class="form-control" name="unique_views">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label>Complete Views</label>
                                <input type="text" class="form-control" name="complete_views">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label>Impressions</label>
                                <input type="text" class="form-control" name="impressions">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label>Likes</label>
                                <input type="text" class="form-control" name="likes">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label>Comments</label>
                                <input type="text" class="form-control" name="comments">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3 mb-3 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary w-100">Update Content</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.campaigns.deleteContents') }}" method="POST">
                    <div class="modal-body">
                        @csrf
                        <input type="hidden" name="id" value="">

                        <div class="text-center">
                            <strong>
                                Are you sure?
                            </strong>
                            <p>
                                Do you want to delete this content
                            </p>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            Close
                        </button>
                        <button type="submit" class="btn btn-danger"><i class="bx bx-check me-1"></i>Delete</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="offcanvasRightLabel">Filter</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <form action="">
                <div class="row">
                    <div class="col-12 mb-3">
                        <label>Title</label>
                        <input type="text" class="form-control" name="title" placeholder="Content title"
                            value="{{ request()->title }}">
                    </div>
                    <div class="col-12 mb-3">
                        <label>Link</label>
                        <input type="text" class="form-control" name="link" placeholder="Content link"
                            value="{{ request()->link }}">
                    </div>
                    <div class="col-12 mb-3">
                        <label>Publisher</label>
                        <select name="package" class="form-select">
                            <option value="">--Select Publisher--</option>
                            @foreach ($publishers as $publisher)
                                <option value="{{ $publisher->id }}">{{ $publisher->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 mb-3">
                        <label>Platform</label>
                        <select name="platform" class="form-select">
                            <option value="">--Select Platform--</option>
                            <option value="youtube" {{ request()->platform == 'youtube' ? 'selected' : '' }}>YouTube
                            </option>
                            <option value="facebook" {{ request()->platform == 'facebook' ? 'selected' : '' }}>Facebook
                            </option>
                        </select>
                    </div>
                    <div class="col-12 mb-3">
                        <label>Sort By</label>
                        <select name="sort" class="form-select">
                            <option value="">--Sort By--</option>
                            <option value="views_asc" {{ request()->sort == 'views_asc' ? 'selected' : '' }}>Views
                                (Ascending)</option>
                            <option value="views_desc" {{ request()->sort == 'views_desc' ? 'selected' : '' }}>Views
                                (Descending)</option>
                        </select>
                    </div>
                </div>
                <div class="row g-1">
                    <div class="col-md-6">
                        <button type="submit" class="btn btn-primary w-100">Filter</button>
                    </div>
                    <div class="col-md-6">
                        <a href="{{ url(request()->path()) }}" class="btn btn-secondary w-100">Clear</a>
                    </div>
                </div>
            </form>
        </div>
    </div>


    @push('scripts')
        <script src="{{ asset('admin/assets/vendor/libs/select2/select2.js') }}"></script>
        <script src="{{ asset('admin/assets/js/select2.js') }}"></script>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.25/jspdf.plugin.autotable.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

        <script>
            $(document).ready(function() {
                $('#editModal').on('show.bs.modal', function(event) {
                    var button = $(event.relatedTarget);
                    var id = button.data('id');
                    var title = button.data('title');
                    var url = button.data('url');
                    var videoId = button.data('video-id');
                    var channelId = button.data('channel-id');
                    var channelName = button.data('channel-name');
                    var channelPlatform = button.data('channel-platform');
                    var views = button.data('views');
                    var fifteenSecondsViews = button.data('fifteen-seconds-views');
                    var uniqueViews = button.data('unique-views');
                    var completeViews = button.data('complete-views');
                    var impressions = button.data('impressions');
                    var likes = button.data('likes');
                    var comments = button.data('comments');

                    var modal = $(this);
                    modal.find('input[name="id"]').val(id);
                    modal.find('input[name="title"]').val(title);
                    modal.find('input[name="url"]').val(url);
                    modal.find('input[name="video_id"]').val(videoId);
                    modal.find('select[name="publisher_channel_id"]').val(channelId);
                    modal.find('input[name="views"]').val(views);
                    modal.find('input[name="fifteen_seconds_views"]').val(fifteenSecondsViews);
                    modal.find('input[name="unique_views"]').val(uniqueViews);
                    modal.find('input[name="complete_views"]').val(completeViews);
                    modal.find('input[name="impressions"]').val(impressions);
                    modal.find('input[name="likes"]').val(likes);
                    modal.find('input[name="comments"]').val(comments);
                });

                $('#deleteModal').on('show.bs.modal', function(event) {
                    var button = $(event.relatedTarget);
                    var id = button.data('id');

                    var modal = $(this);
                    modal.find('input[name="id"]').val(id);
                });

                $('#approveModal').on('show.bs.modal', function(event) {
                    var button = $(event.relatedTarget);
                    var id = button.data('id');

                    var modal = $(this);
                    modal.find('#content_id').val(id);
                });

                $('#select2Multiple').on('change', function() {
                    var selectedOption = $(this).find('option:selected');

                    var platform = selectedOption.data('platform');

                    if (platform == 'youtube') {
                        $('#platformType').val('youtube');
                    } else {
                        $('#platformType').val('facebook');
                    }
                });
            });

            const FILENAME = "{{ $reportFileName }}";

            document.getElementById('downloadBtn').addEventListener('click', function() {
                const {
                    jsPDF
                } = window.jspdf;
                const doc = new jsPDF();

                doc.autoTable({
                    html: '#contentTable',
                    theme: 'striped',
                    headStyles: {
                        fillColor: [41, 128, 185]
                    },
                    margin: {
                        top: 10
                    }
                });

                doc.save(FILENAME + '.pdf');
            });

            document.getElementById('downloadExcelBtn').addEventListener('click', function() {
                const table = document.getElementById('contentTable');
                const workbook = XLSX.utils.table_to_book(table, {
                    sheet: 'contentReport'
                });
                XLSX.writeFile(workbook, FILENAME + '.xlsx');
            });
        </script>
    @endpush

@endsection
