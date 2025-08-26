// Sorting functionality for the table
document.querySelectorAll('th').forEach(header => {
    header.addEventListener('click', () => {
        const table = header.closest('table');
        const tbody = table.querySelector('tbody');
        const rows = Array.from(tbody.querySelectorAll('tr'));

        const index = Array.from(header.parentNode.children).indexOf(header);
        const ascending = header.dataset.order === 'asc';

        rows.sort((a, b) => {
            const cellA = a.children[index].textContent.trim();
            const cellB = b.children[index].textContent.trim();

            return ascending
                ? cellA.localeCompare(cellB)
                : cellB.localeCompare(cellA);
        });

        header.dataset.order = ascending ? 'desc' : 'asc';
        rows.forEach(row => tbody.appendChild(row));
    });
});