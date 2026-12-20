{{-- Previews the file chosen in every [data-program-picture] input inside its .program-field --}}
<script>
    document.querySelectorAll('[data-program-picture]').forEach((input) => {
        const preview = input.closest('.program-field').querySelector('.program-picture-preview');
        const savedPicture = preview.getAttribute('src');

        input.addEventListener('change', () => {
            const [file] = input.files;

            if (preview.src.startsWith('blob:')) {
                URL.revokeObjectURL(preview.src);
            }

            preview.src = file ? URL.createObjectURL(file) : savedPicture;
            preview.hidden = !file && !savedPicture;
        });
    });
</script>
