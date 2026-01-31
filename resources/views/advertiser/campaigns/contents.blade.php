@extends('advertiser.layouts.app')
@section('title', 'Contents')
@section('content')


    <div class="d-flex justify-content-between align-items-end mb-2">
        @if (request()->platform == 'facebook')
            <h5 class="card-title mb-1">Facebook Contents</h5>
        @elseif (request()->platform == 'youtube')
            <h5 class="card-title mb-1">Youtube Contents</h5>
        @else
            <h5 class="card-title mb-1">All Contents</h5>
        @endif
        <div class="d-flex">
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
            @if (count($video_contents))
                <a target="_blank"
                    href="{{ route('advertiser.campaigns.downloadContentReport', $campaign->id) }}{{ $params == '' ? '' : '?' . $params }}"
                    class="btn btn-dark me-1 mb-1 btn-sm" type="button">
                    <i class="bx bx-download"></i> Report
                </a>
            @endif
        </div>
    </div>

    <div class="card">
        <div class="table-responsive text-nowrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Time</th>
                        <th>Channel</th>
                        <th>Title</th>
                        <th>Views</th>
                        <th>15s Views</th>
                        <th>Likes</th>
                        <th>Comments</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @foreach ($video_contents as $video)
                        <tr>
                            <td>{{ $video->created_at->format('d-m-y h:ia') }}</td>
                            <td>{{ $video->publisher_channel->name }}</td>
                            <td class="small">
                                <a href="{{ $video->url }}" target="_blank"
                                    rel="noopener noreferrer">{{ $video->title }}</a>
                            </td>
                            <td>{{ $video->views }}</td>
                            <td>{{ $video->fifteen_seconds_views }}</td>
                            <td>{{ $video->likes }}</td>
                            <td>{{ $video->comments }}</td>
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

@endsection
