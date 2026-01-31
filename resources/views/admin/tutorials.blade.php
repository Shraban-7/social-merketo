@extends('admin.layouts.app')
@section('title', 'Tutorials')
@section('content')
<style>
    .accordion-item {
        margin-bottom: 5px;
    }
</style>

@foreach ($tutorials['images'] as $sectionIndex => $tutorialGroup)
<div class="d-flex justify-content-between align-items-end mb-2">
    <h5 class="mb-0">{{ $tutorialGroup['section'] }}</h5>
</div>
<div class="accordion" id="tutorialAccordion{{ $sectionIndex }}">
    @foreach ($tutorialGroup['items'] as $tutorialIndex => $tutorial)
    <div class="accordion-item">
        <h2 class="accordion-header" id="heading{{ $sectionIndex }}-{{ $tutorialIndex }}">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                data-bs-target="#tutorial-{{ $sectionIndex }}-{{ $tutorialIndex }}" aria-expanded="false"
                aria-controls="tutorial-{{ $sectionIndex }}-{{ $tutorialIndex }}">
                <i class="icon-base bx bx-info-circle me-2"></i>
                {{ $tutorial['title'] }}
            </button>
        </h2>
        <div id="tutorial-{{ $sectionIndex }}-{{ $tutorialIndex }}" class="accordion-collapse collapse"
            aria-labelledby="heading{{ $sectionIndex }}-{{ $tutorialIndex }}"
            data-bs-parent="#tutorialAccordion{{ $sectionIndex }}">
            <div class="accordion-body">
                <img src="{{ asset('admin/assets/tutorial/' . $tutorial['image']) }}"
                    alt="{{ $tutorial['title'] }}" class="img-fluid mb-3" loading="lazy">
                <p>{{ $tutorial['description'] }}</p>
            </div>
        </div>
    </div>
    @endforeach
</div>
<div class="mb-4"></div>
@endforeach


<div class="d-flex justify-content-between align-items-end mb-2">
    <h5 class="mb-0">Videos</h5>
</div>
<div class="accordion" id="videoItems">
    @foreach ($tutorials['videos'] as $index => $video)
    <div class="accordion-item">
        <h2 class="accordion-header" id="videoHeading{{$index}}">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                data-bs-target="#videoItem{{ $index }}" aria-expanded="false"
                aria-controls="videoItem{{ $index }}">
                <i class="icon-base bx bx-info-circle me-2"></i>
                {{ $video['title'] }}
            </button>
        </h2>
        <div id="videoItem{{ $index }}" class="accordion-collapse collapse"
            aria-labelledby="videoHeading{{$index}}"
            data-bs-parent="#videoItems">
            <div class="accordion-body">
                <video controls class="w-100">
                    <source src="{{ storage_url('/tutorials/'.$video['src']) }}" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            </div>
        </div>
    </div>
    @endforeach
</div>

@endsection