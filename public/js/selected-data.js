document.addEventListener("DOMContentLoaded", () => {
    const selectAllCheckbox = document.querySelector("#select-all input[type='checkbox']");
    const checkboxes = document.querySelectorAll("tbody input[type='checkbox']");
    const deleteButtons = document.querySelectorAll('.bg-red-500');

    const updateDeleteButtonState = () => {
        const isAnyChecked = Array.from(checkboxes).some(checkbox => checkbox.checked);

        // Mettre à jour chaque bouton rouge selon les cases cochées
        deleteButtons.forEach(deleteButton => {
            deleteButton.disabled = !isAnyChecked;
            deleteButton.classList.toggle("disabled:bg-red-400", !isAnyChecked);
            deleteButton.classList.toggle("bg-red-500", isAnyChecked);
        });
    };

    checkboxes.forEach(checkbox => {
        checkbox.addEventListener("change", updateDeleteButtonState);
    });

    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener("change", (event) => {
            const isChecked = event.target.checked;
            checkboxes.forEach(checkbox => {
                checkbox.checked = isChecked;
            });
            updateDeleteButtonState();
        });
    }
});
