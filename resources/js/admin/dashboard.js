(() => {
    document.addEventListener('DOMContentLoaded', () => {
        const app = document.getElementById('admin-dashboard-app');
        if (!app) return;

        const activeNav = document.querySelector('.admin-nav .nav-pill.is-active');
        if (activeNav && typeof activeNav.scrollIntoView === 'function') {
            activeNav.scrollIntoView({ behavior: 'auto', inline: 'center', block: 'nearest' });
        }
    });
})();