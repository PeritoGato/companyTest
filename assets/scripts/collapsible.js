// JavaScript for collapsible rows
document.querySelectorAll('.collapsible-row').forEach(row => {
    row.addEventListener('click', () => {
        const nextRow = row.nextElementSibling;
        if (nextRow && nextRow.classList.contains('collapsible-content')) {
            nextRow.style.display = (nextRow.style.display === 'none' || nextRow.style.display === '') ? 'table-row' : 'none';
        }
    });
});