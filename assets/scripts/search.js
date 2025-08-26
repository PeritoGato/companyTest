$(document).ready(function () {
    // Function to toggle collapsible rows
    function initializeCollapsible() {
        $('.collapsible-row').off('click').on('click', function () {
            $(this).next('.collapsible-content').toggle();
        });
    }

    // Initialize collapsible rows on page load
    initializeCollapsible();

    // Search functionality
    $('#searchInput').on('input', function () {
        const searchValue = $(this).val();

        // Fetch table content dynamically
        $.ajax({
            url: 'project_monitoring_report.php',
            type: 'GET',
            data: { search: searchValue },
            success: function (response) {
                // Replace table content
                const newTable = $(response).find('#projectTable tbody').html();
                $('#projectTable tbody').html(newTable);

                // Reinitialize collapsible rows
                initializeCollapsible();
            },
            error: function () {
                alert('Failed to fetch search results.');
            }
        });
    });
});