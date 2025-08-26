document.addEventListener("DOMContentLoaded", function() {
    // Generate ExpensesID
    const expensesIdField = document.getElementById("expenses-id");
    expensesIdField.value = `EXP-${Math.floor(Math.random() * 1000000)}`;

    // Toggle supplier details based on checkbox
    const existingSupplierCheckbox = document.getElementById("existing-supplier");
    const supplierDetails = document.getElementById("supplier-details");
    const supplierIdField = document.createElement("input"); // Create SupplierID field dynamically
    supplierIdField.setAttribute("type", "hidden");
    supplierIdField.setAttribute("name", "supplier-id"); // Give it a name so it can be submitted

    // Function to generate SupplierID
    function generateSupplierID() {
        return `SUP-${Math.floor(Math.random() * 1000000)}`;
    }

    existingSupplierCheckbox.addEventListener("change", function() {
        if (existingSupplierCheckbox.checked) {
            // Show search input for AccountType
            document.getElementById("account-type").type = "search";
            // Hide other supplier details
            document.getElementById("tin-group").parentElement.style.display = "none";
            document.getElementById("address").parentElement.style.display = "none";
            // Remove SupplierID if checkbox is checked
            if (document.contains(supplierIdField)) {
                supplierIdField.remove();
            }
        } else {
            // Show text input for AccountType
            document.getElementById("account-type").type = "text";
            // Show other supplier details
            document.getElementById("tin-group").parentElement.style.display = "block";
            document.getElementById("address").parentElement.style.display = "block";
            // Generate SupplierID and add it to the form
            supplierIdField.value = generateSupplierID();
            if (!document.contains(supplierIdField)) {
                document.getElementById("expenses-form").appendChild(supplierIdField);
            }
        }
    });
});