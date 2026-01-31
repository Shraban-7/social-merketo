<script>
    document.addEventListener('DOMContentLoaded', function() {
        const fileInput = document.getElementById('file-input');
        const imagePreview = document.getElementById('image-preview');
        const removeButton = document.getElementById('remove-image');
        imagePreview.addEventListener('click', () => {
            fileInput.click();
        });
        fileInput.addEventListener('change', (event) => {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    imagePreview.style.backgroundImage = `url(${e.target.result})`;
                    imagePreview.style.backgroundSize = 'cover';
                    imagePreview.style.backgroundPosition = 'center';
                    imagePreview.textContent = '';
                };
                reader.readAsDataURL(file);
                removeButton.classList.remove('d-none');
            }
        });
        removeButton.addEventListener('click', () => {
            imagePreview.style.backgroundImage = 'none';
            imagePreview.textContent = 'Click to Upload';
            removeButton.classList.add('d-none');
            fileInput.value = '';
        });
    });
</script>