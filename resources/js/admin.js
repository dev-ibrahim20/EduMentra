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
