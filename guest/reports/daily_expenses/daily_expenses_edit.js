document.addEventListener("DOMContentLoaded", () => {
    const table = document.getElementById("daily-expenses-table");

    table.addEventListener("click", (event) => {
        const target = event.target;

        // If the edit button is clicked
        if (target.classList.contains("edit-btn")) {
            const row = target.closest("tr");
            const cells = row.querySelectorAll("td:not(:last-child)");

            // Make cells editable
            cells.forEach((cell) => {
                const currentValue = cell.textContent.trim();
                cell.innerHTML = `<input type="text" value="${currentValue}">`;
            });

            // Update buttons
            target.textContent = "Save";
            target.classList.remove("edit-btn");
            target.classList.add("save-btn");

            const cancelButton = document.createElement("button");
            cancelButton.textContent = "Cancel";
            cancelButton.className = "cancel-btn";
            row.lastElementChild.appendChild(cancelButton);
        }

        // If the save button is clicked
        else if (target.classList.contains("save-btn")) {
            const row = target.closest("tr");
            const cells = row.querySelectorAll("td:not(:last-child)");
            const rowData = Array.from(cells).map((cell) => cell.querySelector("input").value.trim());

            // Send data to the server
            fetch("update_daily_expenses.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                },
                body: JSON.stringify({
                    ExpensesID: rowData[0],
                    ExpensesDate: rowData[1],
                    Particulars: rowData[2],
                    SupplierID: rowData[3],
                    CashOut: rowData[4],
                    VAT: rowData[5],
                }),
            })
                .then((response) => response.text())
                .then((data) => {
                    alert(data);

                    // Replace inputs with updated text
                    cells.forEach((cell, index) => {
                        cell.textContent = rowData[index];
                    });

                    // Update buttons
                    target.textContent = "Edit";
                    target.classList.remove("save-btn");
                    target.classList.add("edit-btn");
                    row.lastElementChild.querySelector(".cancel-btn").remove();
                });
        }

        // If the cancel button is clicked
        else if (target.classList.contains("cancel-btn")) {
            const row = target.closest("tr");
            const cells = row.querySelectorAll("td:not(:last-child)");

            // Revert changes to original values
            cells.forEach((cell) => {
                const originalValue = cell.getAttribute("data-original-value");
                cell.textContent = originalValue;
                cell.removeAttribute("data-original-value");
            });

            // Update buttons
            target.closest("td").querySelector(".save-btn").textContent = "Edit";
            target.closest("td").querySelector(".save-btn").classList.add("edit-btn");
            target.closest("td").querySelector(".save-btn").classList.remove("save-btn");
            target.remove();
        }
    });
});