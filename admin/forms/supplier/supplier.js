window.onload = function() {
    // Function to generate a unique SupplierID with the format "SUP_"
    function generateSupplierID() {
        return `SUP-${Math.floor(Math.random() * 1000000)}`;
    }

    // Set the generated SupplierID to the input field with id "supplier-id"
    const supplierIDField = document.getElementById('supplier-id');
    supplierIDField.value = generateSupplierID(); // Assign the generated SupplierID to the input field
};
