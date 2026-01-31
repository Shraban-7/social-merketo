@if ($message = Session::get('success'))
    @component('components.toastr', [
        'type' => 'bg-success',
        'icon' => 'bx-check-circle',
        'title' => 'Success',
        'message' => $message
    ])
    @endcomponent
@endif

@if ($message = Session::get('error'))
    @component('components.toastr', [
        'type' => 'bg-danger',
        'icon' => 'bx-error',
        'title' => 'Error',
        'message' => $message
    ])
    @endcomponent
@endif

@if ($message = Session::get('warning'))
    @component('components.toastr', [
        'type' => 'bg-warning',
        'icon' => 'bx-error-circle',
        'title' => 'Warning',
        'message' => $message
    ])
    @endcomponent
@endif

@if ($message = Session::get('info'))
    @component('components.toastr', [
        'type' => 'bg-info',
        'icon' => 'bx-info-circle',
        'title' => 'Info',
        'message' => $message
    ])
    @endcomponent
@endif

@if ($errors->any())
    @foreach ($errors->all() as $error)
        @component('components.toastr', [
            'type' => 'bg-danger',
            'icon' => 'bx-error',
            'title' => 'Validation Error',
            'message' => $error
        ])
        @endcomponent
    @endforeach
@endif

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toastElements = document.querySelectorAll('.bs-toast.toast');
        toastElements.forEach(toastElement => {
            const toastInstance = new bootstrap.Toast(toastElement);
            toastInstance.show();
        });
    });
</script>
