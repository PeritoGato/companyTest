document.addEventListener("DOMContentLoaded", () => {
    const table = document.getElementById("payroll-table");

    table.addEventListener("click", (event) => {
        const target = event.target;

        // If the edit button is clicked
        if (target.classList.contains("edit-btn")) {
            const row = target.closest("tr");
            const cells = row.querySelectorAll("td:not(:last-child)");

            // Store original values and make cells editable
            cells.forEach((cell) => {
                const currentValue = cell.textContent.trim();
                cell.setAttribute("data-original-value", currentValue);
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

            // Validation: check for empty fields or non-numeric values
            if (rowData.some((value) => value === "")) {
                alert("All fields must be filled out.");
                return;
            }
            const isValid = rowData.slice(1).every((value) => !isNaN(value));
            if (!isValid) {
                alert("Please make sure all values are valid numbers.");
                return;
            }

            // Show loading state
            target.textContent = "Saving...";
            target.disabled = true;

            // Send data to the server
            fetch("update_payroll.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                },
                body: JSON.stringify({
                    ProjectID: rowData[0],
                    January15: rowData[1],
                    January30: rowData[2],
                    February15: rowData[3],
                    February30: rowData[4],
                    March15: rowData[5],
                    March30: rowData[6],
                    April15: rowData[7],
                    April30: rowData[8],
                    May15: rowData[9],
                    May30: rowData[10],
                    June15: rowData[11],
                    June30: rowData[12],
                    July15: rowData[13],
                    July30: rowData[14],
                    August15: rowData[15],
                    August30: rowData[16],
                    September15: rowData[17],
                    September30: rowData[18],
                    October15: rowData[19],
                    October30: rowData[20],
                    November15: rowData[21],
                    November30: rowData[22],
                    December15: rowData[23],
                    December30: rowData[24],
                    TotalPayroll: rowData[25],
                }),
            })
                .then((response) => {
                    if (!response.ok) {
                        throw new Error("Failed to update payroll data.");
                    }
                    return response.text();
                })
                .then((data) => {
                    alert(data);

                    // Replace inputs with updated text
                    cells.forEach((cell, index) => {
                        cell.textContent = rowData[index];
                        cell.removeAttribute("data-original-value");
                    });

                    // Update buttons
                    target.textContent = "Edit";
                    target.classList.remove("save-btn");
                    target.classList.add("edit-btn");
                    row.lastElementChild.querySelector(".cancel-btn").remove();
                })
                .catch((error) => {
                    alert("Error: " + error.message);
                    target.textContent = "Edit";
                    target.disabled = false;
                });
        }

        // If the cancel button is clicked
        else if (target.classList.contains("cancel-btn")) {
            const row = target.closest("tr");
            const cells = row.querySelectorAll("td:not(:last-child)");

            // Revert changes to original values
            cells.forEach((cell) => {
                const originalValue = cell.getAttribute("data-original-value");
                if (originalValue !== null) {
                    cell.textContent = originalValue;
                    cell.removeAttribute("data-original-value");
                }
            });

            // Update buttons
            const saveButton = row.lastElementChild.querySelector(".save-btn");
            saveButton.textContent = "Edit";
            saveButton.classList.add("edit-btn");
            saveButton.classList.remove("save-btn");
            target.remove();
        }
    });
});