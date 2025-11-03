document.addEventListener('DOMContentLoaded', () => {
  const slidingMenu = document.getElementById('sliding-menu');
  const menuToggle = document.querySelector('.show-menu');
  const closeButton = document.querySelector('.sliding-menu__close');
  const menuContent = document.querySelector('.sliding-menu__content');
  const body = document.body;

  if (slidingMenu && menuToggle && closeButton && menuContent) {
    // Open menu
    menuToggle.addEventListener('click', () => {
      slidingMenu.classList.add('active');
      body.classList.add('menu-open');

      // Set focus to close button for accessibility
      setTimeout(() => {
        closeButton.focus();
      }, 100);
    });

    // Close menu function
    const closeMenu = () => {
      slidingMenu.classList.remove('active');
      body.classList.remove('menu-open');
      menuToggle.focus();
    };

    // Close menu
    closeButton.addEventListener('click', closeMenu);

    // Close menu on escape key
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && slidingMenu.classList.contains('active')) {
        closeMenu();
      }
    });

    // Close menu when clicking outside content area
    document.addEventListener('click', (e) => {
      // Only check if menu is active
      if (!slidingMenu.classList.contains('active')) return;

      // Check if click is outside the menu content and not on the menu toggle button
      if (!menuContent.contains(e.target) && !menuToggle.contains(e.target)) {
        closeMenu();
      }
    });

    // Prevent body scroll when menu is open
    slidingMenu.addEventListener('touchmove', (e) => {
      if (slidingMenu.classList.contains('active')) {
        e.preventDefault();
      }
    }, { passive: false });
  }
});
