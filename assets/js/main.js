document.addEventListener('DOMContentLoaded', () => {
    const mobileToggle = document.querySelector('.dnt-mobile-toggle');
    const navMenu = document.querySelector('.dnt-nav-menu');

    if (!mobileToggle || !navMenu) return;

    // SVG Icons
    const hamburgerSVG = `<svg class="dnt-icon-md" viewBox="0 0 24 24"><path d="M3 18h18v-2H3v2zm0-5h18v-2H3v2zm0-7v2h18V6H3z"/></svg>`;
    const closeSVG = `<svg class="dnt-icon-md" viewBox="0 0 24 24"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg>`;

    // Helper function to update menu state & icon
    const setMenuState = (open) => {
        navMenu.classList.toggle('is-active', open);
        mobileToggle.classList.toggle('is-active', open);
        mobileToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        mobileToggle.innerHTML = open ? closeSVG : hamburgerSVG;
    };

    // Toggle button click listener
    mobileToggle.addEventListener('click', (e) => {
        e.stopPropagation(); // Prevent immediate closing from document click
        const isOpen = navMenu.classList.contains('is-active');
        setMenuState(!isOpen);
    });

    // Close menu when clicking outside
    document.addEventListener('click', (event) => {
        if (!mobileToggle.contains(event.target) && !navMenu.contains(event.target)) {
            setMenuState(false);
        }
    });

    // Close menu on ESC key press
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && navMenu.classList.contains('is-active')) {
            setMenuState(false);
            mobileToggle.focus();
        }
    });
});