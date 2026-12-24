const searchInput = document.querySelector('[data-admin-search]');
const searchList = document.querySelector('[data-admin-search-list]');
const topbarNotificationsToggle = document.querySelector('[data-topbar-notifications-toggle]');
const topbarNotificationsMenu = document.querySelector('[data-topbar-notifications-menu]');
const topbarUserToggle = document.querySelector('[data-topbar-user-toggle]');
const topbarUserMenu = document.querySelector('[data-topbar-user-menu]');

const closeTopbarMenus = (except = null) => {
    for (const menu of [
        [topbarNotificationsToggle, topbarNotificationsMenu],
        [topbarUserToggle, topbarUserMenu],
    ]) {
        const [toggle, panel] = menu;
        if (panel && panel !== except) {
            panel.hidden = true;
            toggle?.setAttribute('aria-expanded', 'false');
        }
    }
};

const toggleTopbarMenu = (toggle, panel) => {
    if (!(toggle instanceof HTMLButtonElement) || !(panel instanceof HTMLElement)) {
        return;
    }

    const willOpen = panel.hidden;
    closeTopbarMenus(panel);
    panel.hidden = !willOpen;
    toggle.setAttribute('aria-expanded', String(willOpen));
};

topbarNotificationsToggle?.addEventListener('click', (event) => {
    event.stopPropagation();
    toggleTopbarMenu(topbarNotificationsToggle, topbarNotificationsMenu);
});

topbarUserToggle?.addEventListener('click', (event) => {
    event.stopPropagation();
    toggleTopbarMenu(topbarUserToggle, topbarUserMenu);
});

document.addEventListener('click', (event) => {
    if (event.target instanceof Element && event.target.closest('.topbar-popover')) {
        return;
    }
    closeTopbarMenus();
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        closeTopbarMenus();
        searchInput?.blur();
    }
});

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

}

document.addEventListener('keydown', (event) => {
    if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
        event.preventDefault();
        searchInput?.focus();
    }
});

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

document.querySelectorAll('[data-instructor-repeat-list]').forEach((list) => {
    if (!(list instanceof HTMLElement)) {
        return;
    }

    const field = list.dataset.field;
    const addButton = document.querySelector(`[data-instructor-list-add="${field}"]`);

    if (!field || !(addButton instanceof HTMLButtonElement)) {
        return;
    }

    addButton.addEventListener('click', () => {
        const row = document.createElement('div');
        row.className = 'program-feature-row';

        const input = document.createElement('input');
        input.type = 'text';
        input.name = `${field}[]`;
        input.maxLength = field === 'language' ? 80 : 150;
        input.placeholder = field === 'language' ? 'اكتب لغة' : 'اكتب مجال التركيز';
        input.required = true;
        input.setAttribute('aria-label', field === 'language' ? 'لغة إضافية' : 'مجال تركيز إضافي');

        const removeButton = document.createElement('button');
        removeButton.type = 'button';
        removeButton.className = 'program-feature-remove';
        removeButton.textContent = 'حذف';
        removeButton.setAttribute('aria-label', field === 'language' ? 'حذف اللغة' : 'حذف مجال التركيز');

        row.append(input, removeButton);
        list.append(row);
        input.focus();
    });

    list.addEventListener('click', (event) => {
        if (!(event.target instanceof Element)) {
            return;
        }

        const row = event.target.closest('.program-feature-row');

        if (event.target.closest('.program-feature-remove') && row && list.children.length > 1) {
            row.remove();
        }
    });
});

const learningActionItemList = document.querySelector('[data-learning-action-item-list]');
const addLearningActionItemButton = document.querySelector('[data-learning-action-item-add]');
const learningActionItemTemplate = document.querySelector('[data-learning-action-item-template]');

if (
    learningActionItemList instanceof HTMLElement
    && addLearningActionItemButton instanceof HTMLButtonElement
    && learningActionItemTemplate instanceof HTMLTemplateElement
) {
    const existingIndexes = [...learningActionItemList.querySelectorAll('input[name^="items["]')]
        .map((input) => input.name.match(/^items\[(\d+)\]/))
        .filter((match) => match !== null)
        .map((match) => Number(match[1]));
    let nextItemIndex = existingIndexes.length > 0 ? Math.max(...existingIndexes) + 1 : 0;

    addLearningActionItemButton.addEventListener('click', () => {
        if (learningActionItemList.children.length >= 20) {
            return;
        }

        const row = learningActionItemTemplate.content.firstElementChild?.cloneNode(true);

        if (!(row instanceof HTMLElement)) {
            return;
        }

        row.querySelectorAll('input, textarea, label').forEach((element) => {
            ['name', 'id', 'for'].forEach((attribute) => {
                const value = element.getAttribute(attribute);

                if (value !== null) {
                    element.setAttribute(attribute, value.replaceAll('__INDEX__', String(nextItemIndex)));
                }
            });
        });
        nextItemIndex += 1;
        learningActionItemList.append(row);
        row.querySelector('input')?.focus();
    });

    learningActionItemList.addEventListener('click', (event) => {
        if (!(event.target instanceof Element) || !event.target.closest('.program-feature-remove')) {
            return;
        }

        const row = event.target.closest('.learning-action-item-row');

        if (row && learningActionItemList.children.length > 1) {
            row.remove();
        }
    });
}

const instructorCertificateList = document.querySelector('[data-instructor-certificate-list]');
const addInstructorCertificateButton = document.querySelector('[data-instructor-certificate-add]');
const instructorCertificateTemplate = document.querySelector('[data-instructor-certificate-template]');

if (
    instructorCertificateList instanceof HTMLElement
    && addInstructorCertificateButton instanceof HTMLButtonElement
    && instructorCertificateTemplate instanceof HTMLTemplateElement
) {
    const existingIndexes = [...instructorCertificateList.querySelectorAll('input[name^="certificates["]')]
        .map((input) => input.name.match(/^certificates\[(\d+)\]/))
        .filter((match) => match !== null)
        .map((match) => Number(match[1]));
    let nextCertificateIndex = existingIndexes.length > 0 ? Math.max(...existingIndexes) + 1 : 0;

    addInstructorCertificateButton.addEventListener('click', () => {
        const row = instructorCertificateTemplate.content.cloneNode(true);

        if (!(row instanceof DocumentFragment)) {
            return;
        }

        row.querySelectorAll('input').forEach((input) => {
            input.name = input.name.replaceAll('__INDEX__', String(nextCertificateIndex));
        });
        nextCertificateIndex += 1;
        instructorCertificateList.append(row);
    });

    instructorCertificateList.addEventListener('click', (event) => {
        if (!(event.target instanceof Element) || !event.target.closest('.program-feature-remove')) {
            return;
        }

        event.target.closest('.instructor-certificate-row')?.remove();
    });
}

const instructorPictureInput = document.querySelector('[data-instructor-picture-input]');
const instructorPicturePreview = document.querySelector('[data-instructor-picture-preview]');

if (instructorPictureInput instanceof HTMLInputElement && instructorPicturePreview instanceof HTMLImageElement) {
    let previewUrl = null;

    instructorPictureInput.addEventListener('change', () => {
        const [file] = instructorPictureInput.files ?? [];

        if (!file || !['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
            return;
        }

        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
        }

        previewUrl = URL.createObjectURL(file);
        instructorPicturePreview.src = previewUrl;
        instructorPicturePreview.alt = `معاينة الصورة الشخصية: ${file.name}`;
        instructorPicturePreview.hidden = false;
    });

    window.addEventListener('pagehide', () => {
        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
        }
    }, { once: true });
}
