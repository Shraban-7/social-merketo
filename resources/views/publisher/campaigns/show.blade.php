@extends('admin.layouts.app')
@section('title', 'Campaigns')
@section('content')

    <div class="d-flex justify-content-between align-items-end mb-3">
        <h4 class="fw-bold mb-0"><span class="fw-normal">Campaign: {{ $campaign->name }}</h4>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="bx bx-plus"></i> Add Content
        </button>
    </div>

    <div class="table-responsive text-nowrap">
        <table class="table table-bordered bg-white">
            <thead>
                <tr>
                    <th>SL</th>
                    <th>Title</th>
                    <th>Views</th>
                    <th>Likes</th>
                    <th>Comments</th>
                    <th>Upload Time</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($contents as $content)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <a href="{{ $content->url }}" target="_blank'">{{ $content->title }}</a>
                        </td>
                        <td>{{ $content->views }}</td>
                        <td>{{ $content->likes }}</td>
                        <td>{{ $content->comments }}</td>
                        <td>{{ $content->created_at->diffForHumans() }}</td>
                        <td>
                            @if ($content->status == 1)
                                <div class="d-flex gap-3 ">
                                    <button class="btn btn-light btn-sm border" title="Edit" type="button"
                                        data-bs-toggle="modal" data-bs-target="#editModal" data-id="{{ $content->id }}"
                                        data-title="{{ $content->title }}" data-url="{{ $content->url }}"
                                        data-video-id="{{ $content->video_id }}"
                                        data-channel-id="{{ $content->publisher_channel->id }}"
                                        data-channel-name="{{ $content->publisher_channel->name }}"
                                        data-channel-platform="{{ $content->publisher_channel->platform }}"
                                        data-views="{{ $content->views }}"
                                        data-fifteen-seconds-views="{{ $content->fifteen_seconds_views }}"
                                        data-unique-views="{{ $content->unique_views }}"
                                        data-complete-views="{{ $content->complete_views }}"
                                        data-impressions="{{ $content->impressions }}"
                                        data-likes="{{ $content->likes }}"
                                        data-comments="{{ $content->comments }}">
                                        <i class="bx bx-edit"></i>
                                    </button>
                                    <button class="btn btn-light btn-sm border" title="Delete" data-bs-toggle="modal"
                                        data-bs-target="#deleteModal" data-id="{{ $content->id }}">
                                        <i class="bx bx-trash"></i>
                                    </button>
                                </div>
                            @else
                                <span class="badge bg-warning">Pending</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Content</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('publisher.contents.store', $campaign->id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="campaign_id" value="{{ $campaign->id }}">
                        <div class="row">
                            <div class="col-6 mb-3">
                                <label for="select2Multiple">Channel / Page</label>
                                <select name="channel_id" id="select2Multiple" class="select2 form-select" required
                                    placeholder="Select Channel/Page">
                                    <option></option>
                                    @foreach ($channels as $channel)
                                        <option value="{{ $channel->id }}">{{ $channel->name }} |
                                            {{ $channel->platform }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Content Title</label>
                                <input type="text" class="form-control" name="title"
                                    placeholder="Paste facebook/youtube video title">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Content Link</label>
                                <input type="text" class="form-control" name="url"
                                    placeholder="Paste facebook/youtube video link">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Video id</label>
                                <input type="text" class="form-control" name="video_id"
                                    placeholder="Paste facebook/youtube video id">
                            </div>
                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">Save Content</button>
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
                    <form action="{{ route('publisher.contents.update') }}" method="POST">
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
                <form action="{{ route('publisher.contents.delete') }}" method="POST">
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

    @push('scripts')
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
            })
        </script>
    @endpush
@endsection
