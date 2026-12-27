window.addEventListener('DOMContentLoaded', () => {
    const fileInput = document.getElementById('fileInput');
    const form = document.getElementById('uploadForm');

    if (!fileInput || !form) {
        return;
    }

    const allowedTypes = ['image/jpeg', 'image/png'];
    const maxBytes = 2 * 1024 * 1024;

    fileInput.addEventListener('change', () => {
        if (!fileInput.files || fileInput.files.length === 0) {
            return;
        }

        const selectedFile = fileInput.files[0];
        if (selectedFile.type && !allowedTypes.includes(selectedFile.type)) {
            window.alert('Please select a JPEG or PNG image.');
            fileInput.value = '';
            return;
        }

        if (selectedFile.size > maxBytes) {
            window.alert('Selected image must be 2 MB or smaller.');
            fileInput.value = '';
            return;
        }

        form.submit();
    });
});
