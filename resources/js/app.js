// Toggle sidebar pada layar kecil (layout bersama SiAkad).
document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    if (!sidebar || !overlay) return;

    const toggle = (buka) => {
        sidebar.classList.toggle('-translate-x-full', !buka);
        overlay.classList.toggle('hidden', !buka);
    };

    document.querySelectorAll('[data-sidebar-toggle]').forEach((tombol) => {
        tombol.addEventListener('click', () => toggle(sidebar.classList.contains('-translate-x-full')));
    });
    overlay.addEventListener('click', () => toggle(false));
});
