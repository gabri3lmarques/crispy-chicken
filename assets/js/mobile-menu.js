/**
 * Crispy Chicken - Mobile Menu Controller
 */
document.addEventListener('DOMContentLoaded', () => {
    const openBtn = document.getElementById('btn-open-mobile-menu');
    const closeBtn = document.getElementById('btn-close-mobile-menu');
    const drawer = document.getElementById('mobile-menu-drawer');

    if (!drawer) return;

    function openMenu() {
        drawer.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function closeMenu() {
        drawer.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    if (openBtn) {
        openBtn.addEventListener('click', (e) => {
            e.preventDefault();
            openMenu();
        });
    }

    if (closeBtn) {
        closeBtn.addEventListener('click', (e) => {
            e.preventDefault();
            closeMenu();
        });
    }

    // Fechar ao pressionar ESC
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !drawer.classList.contains('hidden')) {
            closeMenu();
        }
    });

    // Fechar ao clicar em links dentro do menu
    drawer.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', () => {
            closeMenu();
        });
    });
});
