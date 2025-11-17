document.addEventListener('DOMContentLoaded', () => {
    const dropdowns = document.querySelectorAll('.dropdown');

    dropdowns.forEach(dropdown => {
        const toggle = dropdown.querySelector('.dropdown-toggle');
        if (!toggle) return;  // ← skip if there’s no toggle button

        toggle.addEventListener('click', () => {
            dropdown.classList.toggle('active');
        });
    });
});
