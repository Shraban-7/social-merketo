<div class="bs-toast toast toast-placement-ex end-0 m-2 fade {{ $type }} hide"
    role="alert"
    aria-live="assertive"
    aria-atomic="true"
    data-delay="3000">
    <div class="toast-header">
        <i class="bx {{ $icon }} me-2"></i>
        <div class="me-auto fw-semibold">{{ $title }}</div>
        <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
    <div class="toast-body">{{ $message }}</div>
</div>