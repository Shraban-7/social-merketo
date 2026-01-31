<div class="modal fade" id="insightEditModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Insights</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.campaigns.updateInsights', $campaign->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label>CPM</label>
                            <input type="number" class="form-control" name="cpm" value="{{ $campaign->cpm }}"
                                required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>CPV</label>
                            <input type="number" class="form-control" name="cpv" value="{{ $campaign->cpv }}"
                                required>
                        </div>
                    </div>
                    <h4 class="mb-3">Facebook</h4>
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label>Impressions</label>
                            <input type="number" class="form-control" name="fb_impressions" value="{{ old('fb_impressions',$campaign->fb_impressions) }}"
                                required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>Views</label>
                            <input type="number" class="form-control" name="fb_views" value="{{ old('fb_views ',$campaign->fb_views ) }}"
                                required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>15s Views</label>
                            <input type="number" class="form-control" name="fb_fifteen_seconds_views"
                                value="{{ old('fb_fifteen_seconds_views',$campaign->fb_fifteen_seconds_views)  }}" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>Likes</label>
                            <input type="number" class="form-control" name="fb_likes" value="{{ old('fb_likes',$campaign->fb_likes) }}"
                                required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>Comments</label>
                            <input type="number" class="form-control" name="fb_comments"
                                value="{{ old('fb_comments',$campaign->fb_comments)  }}" required>
                        </div>
                    </div>
                    <h4 class="mb-3">Youtube</h4>
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label>Impressions</label>
                            <input type="number" class="form-control" name="yt_impressions"
                                value="{{ old('yt_impressions',$campaign->yt_impressions)  }}" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>Views</label>
                            <input type="number" class="form-control" name="yt_views"
                                value="{{ old('yt_views',$campaign->yt_views)  }}" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>Likes</label>
                            <input type="number" class="form-control" name="yt_likes"
                                value="{{ old('yt_likes',$campaign->yt_likes)  }}" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>Comments</label>
                            <input type="number" class="form-control" name="yt_comments"
                                value="{{ old('yt_comments ',$campaign->yt_comments ) }}" required>
                        </div>
                    </div>


                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        Close
                    </button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>

        </div>
    </div>
</div>
