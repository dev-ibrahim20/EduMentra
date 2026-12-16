const searchInput = document.querySelector('[data-admin-search]');
const searchList = document.querySelector('[data-admin-search-list]');

if (searchInput && searchList) {
    const rows = [...searchList.querySelectorAll('[data-admin-search-item]')];
    const emptyState = searchList.querySelector('[data-admin-search-empty]');

    const filterStudents = () => {
        const query = searchInput.value.trim().toLocaleLowerCase('ar');
        let visibleRows = 0;

        for (const row of rows) {
            const matches = row.textContent.toLocaleLowerCase('ar').includes(query);
            row.hidden = !matches;
            visibleRows += Number(matches);
        }

        if (emptyState) {
            emptyState.hidden = visibleRows > 0;
        }
    };

    searchInput.addEventListener('input', filterStudents);

    document.addEventListener('keydown', (event) => {
        if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
            event.preventDefault();
            searchInput.focus();
        }
    });
}

const confirmDialog = document.querySelector('[data-admin-confirm-dialog]');

if (confirmDialog instanceof HTMLDialogElement) {
    const confirmItem = confirmDialog.querySelector('[data-admin-confirm-item]');
    const cancelButton = confirmDialog.querySelector('[data-admin-confirm-cancel]');
    const deleteButton = confirmDialog.querySelector('[data-admin-confirm-delete]');
    let pendingForm = null;
    let confirmedForm = null;

    document.addEventListener('submit', (event) => {
        const form = event.target;

        if (!(form instanceof HTMLFormElement) || !form.matches('[data-admin-confirm-form]')) {
            return;
        }

        if (confirmedForm === form) {
            confirmedForm = null;
            return;
        }

        event.preventDefault();
        pendingForm = form;

        if (confirmItem instanceof HTMLElement) {
            confirmItem.textContent = form.dataset.confirmItem ?? '';
            confirmItem.hidden = confirmItem.textContent.length === 0;
        }

        confirmDialog.showModal();
    });

    cancelButton?.addEventListener('click', () => {
        confirmDialog.close();
        pendingForm = null;
    });

    deleteButton?.addEventListener('click', () => {
        if (!pendingForm) {
            return;
        }

        confirmedForm = pendingForm;
        pendingForm = null;
        confirmDialog.close();
        confirmedForm.requestSubmit();
    });

    confirmDialog.addEventListener('close', () => {
        pendingForm = null;
    });
}

const reviewImageInput = document.querySelector('[data-review-image-input]');
const reviewImagePreview = document.querySelector('[data-review-image-preview]');
const reviewUploadIcon = document.querySelector('[data-review-upload-icon]');
const reviewUploadTitle = document.querySelector('[data-review-upload-title]');
const reviewUploadFilename = document.querySelector('[data-review-upload-filename]');

if (
    reviewImageInput instanceof HTMLInputElement
    && reviewImagePreview instanceof HTMLImageElement
    && reviewUploadIcon instanceof HTMLElement
    && reviewUploadTitle instanceof HTMLElement
    && reviewUploadFilename instanceof HTMLElement
) {
    let previewUrl = null;

    reviewImageInput.addEventListener('change', () => {
        const [file] = reviewImageInput.files ?? [];

        if (!file || !['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
            return;
        }

        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
        }

        previewUrl = URL.createObjectURL(file);
        reviewImagePreview.src = previewUrl;
        reviewImagePreview.alt = `معاينة الصورة المختارة: ${file.name}`;
        reviewImagePreview.hidden = false;
        reviewUploadIcon.hidden = true;
        reviewUploadTitle.textContent = 'معاينة الصورة المختارة';
        reviewUploadFilename.textContent = file.name;
    });

    window.addEventListener('pagehide', () => {
        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
        }
    }, { once: true });
}

const programPictureInput = document.querySelector('[data-program-picture-input]');
const programPicturePreview = document.querySelector('[data-program-picture-preview]');

if (programPictureInput instanceof HTMLInputElement && programPicturePreview instanceof HTMLImageElement) {
    let previewUrl = null;

    programPictureInput.addEventListener('change', () => {
        const [file] = programPictureInput.files ?? [];

        if (!file || !['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
            return;
        }

        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
        }

        previewUrl = URL.createObjectURL(file);
        programPicturePreview.src = previewUrl;
        programPicturePreview.alt = `معاينة صورة البرنامج: ${file.name}`;
        programPicturePreview.hidden = false;
    });

    window.addEventListener('pagehide', () => {
        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
        }
    }, { once: true });
}

const programFeatureList = document.querySelector('[data-program-feature-list]');
const addProgramFeatureButton = document.querySelector('[data-program-feature-add]');

if (programFeatureList instanceof HTMLElement && addProgramFeatureButton instanceof HTMLButtonElement) {
    addProgramFeatureButton.addEventListener('click', () => {
        const item = document.createElement('div');
        item.className = 'program-feature-row';

        const input = document.createElement('input');
        input.type = 'text';
        input.name = 'features[]';
        input.maxLength = 255;
        input.placeholder = 'اكتب ميزة للكورس';
        input.required = true;
        input.setAttribute('aria-label', 'ميزة إضافية للكورس');

        const removeButton = document.createElement('button');
        removeButton.type = 'button';
        removeButton.className = 'program-feature-remove';
        removeButton.textContent = 'حذف';
        removeButton.setAttribute('aria-label', 'حذف الميزة');

        item.append(input, removeButton);
        programFeatureList.append(item);
        input.focus();
    });

    programFeatureList.addEventListener('click', (event) => {
        if (!(event.target instanceof Element)) {
            return;
        }

        const removeButton = event.target.closest('.program-feature-remove');
        const row = removeButton?.closest('.program-feature-row');

        if (row && programFeatureList.querySelectorAll('.program-feature-row').length > 1) {
            row.remove();
        }
    });
}
