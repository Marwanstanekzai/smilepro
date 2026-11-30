document.addEventListener('DOMContentLoaded', () => {
    const menuButton = document.querySelector('[data-mobile-menu-toggle]');
    const mobileMenu = document.querySelector('[data-mobile-menu]');
    const openIcon = document.querySelector('[data-menu-icon-open]');
    const closeIcon = document.querySelector('[data-menu-icon-close]');
    const header = document.querySelector('[data-site-header]');

    const setMenuOpen = (isOpen) => {
        if (!menuButton || !mobileMenu) {
            return;
        }

        menuButton.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        mobileMenu.classList.toggle('hidden', !isOpen);

        if (openIcon && closeIcon) {
            openIcon.classList.toggle('hidden', isOpen);
            closeIcon.classList.toggle('hidden', !isOpen);
        }
    };

    if (menuButton && mobileMenu) {
        menuButton.addEventListener('click', () => {
            const expanded = menuButton.getAttribute('aria-expanded') === 'true';
            setMenuOpen(!expanded);
        });

        mobileMenu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => setMenuOpen(false));
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                setMenuOpen(false);
            }
        });
    }

    const portalMenuButton = document.querySelector('[data-portal-menu-toggle]');
    const portalMobileMenu = document.querySelector('[data-portal-mobile-menu]');

    if (portalMenuButton && portalMobileMenu) {
        portalMenuButton.addEventListener('click', () => {
            const isHidden = portalMobileMenu.classList.toggle('hidden');
            portalMenuButton.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
        });
    }

    const sidebarToggle = document.querySelector('[data-admin-sidebar-toggle]');
    const adminSidebar = document.querySelector('[data-admin-sidebar]');

    if (sidebarToggle && adminSidebar) {
        sidebarToggle.addEventListener('click', () => {
            const isHidden = adminSidebar.classList.toggle('hidden');
            sidebarToggle.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
        });
    }

    if (header) {
        const updateHeaderShadow = () => {
            header.classList.toggle('shadow-sm', window.scrollY > 8);
        };

        updateHeaderShadow();
        window.addEventListener('scroll', updateHeaderShadow, { passive: true });
    }
});
