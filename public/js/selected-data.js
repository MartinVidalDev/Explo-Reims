document.addEventListener('DOMContentLoaded', () => {
    const selectAllCheckbox = document.getElementById('select-all');
    const checkboxes = document.querySelectorAll('tbody input[type="checkbox"]');

    selectAllCheckbox.addEventListener('change', (event) => {
        const isChecked = event.target.checked;
        checkboxes.forEach(checkbox => {
            checkbox.checked = isChecked;
        });
    });
});