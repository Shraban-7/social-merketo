@extends('admin.layouts.app')
@section('title', 'Tutorials')
@section('content')

<h5 class="mb-2">Tutorials</h5>

<div class="accordion" id="tutorialItems">
    @foreach ($tutorials as $index => $tutorial)
    <div class="accordion-item mb-2 border">
        <h2 class="accordion-header" id="tutorialHeading{{$index}}">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                data-bs-target="#tutorialItem{{ $index }}" aria-expanded="false"
                aria-controls="tutorialItem{{ $index }}">
                <i class="icon-base bx bx-info-circle me-2"></i>
                Step-{{ $index + 1 }} : <span class="fw-bold ms-1">{{ $tutorial['title'] }}</span>
            </button>
        </h2>
        <div id="tutorialItem{{ $index }}" class="accordion-collapse collapse"
            aria-labelledby="tutorialHeading{{$index}}"
            data-bs-parent="#tutorialItems">
            <div class="accordion-body">
                <img src="{{ asset('assets/tutorials/meta_app/'.$tutorial['image']) }}" alt="{{ $tutorial['title'] }}" class="img-fluid">
            </div>
        </div>
    </div>
    @endforeach
</div>

@endsection