<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasRightLabel">Filter</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <form action="">
            {{ $slot }}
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