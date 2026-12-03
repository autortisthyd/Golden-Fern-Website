document.addEventListener('DOMContentLoaded', () => {
  // Mobile Menu Logic
  const menuBtn = document.getElementById('mobile-menu-btn');
  const closeMenuBtn = document.getElementById('close-menu-btn');
  const mobileMenu = document.getElementById('mobile-menu');

  if (menuBtn && closeMenuBtn && mobileMenu) {
    const setMenu = (open) => {
      mobileMenu.classList.toggle('open', open);
      menuBtn.setAttribute('aria-expanded', String(open));
      document.body.style.overflow = open ? 'hidden' : '';
    };

    menuBtn.addEventListener('click', () => setMenu(true));
    closeMenuBtn.addEventListener('click', () => setMenu(false));
    // Escape is the expected way out of a full-screen overlay, and it's the
    // only way out for anyone not using a pointer.
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && mobileMenu.classList.contains('open')) setMenu(false);
    });

    // Mega-menu columns: hovering or focusing a section swaps the right-hand
    // panel to that section's children. Every panel is already in the markup
    // (site-header.php), so this only flips visibility — the menu structure
    // lives in PHP, in one place.
    const sections = mobileMenu.querySelectorAll('[data-section]');
    const panels = mobileMenu.querySelectorAll('[data-panel]');
    const showPanel = (slug) => {
      panels.forEach((panel) => { panel.hidden = panel.dataset.panel !== slug; });
      sections.forEach((link) => {
        if (link.dataset.section === slug) link.dataset.active = 'true';
        else delete link.dataset.active;
      });
    };
    sections.forEach((link) => {
      link.addEventListener('mouseenter', () => showPanel(link.dataset.section));
      link.addEventListener('focus', () => showPanel(link.dataset.section));
    });
  }

  // Sticky Header Logic
  const header = document.getElementById('site-header');
  if (header) {
    window.addEventListener('scroll', () => {
      if (window.scrollY > 50) {
        header.classList.add('scrolled');
        header.classList.replace('bg-transparent', 'bg-primary-bg/95');
        header.classList.replace('text-white', 'text-forest-green');
      } else {
        header.classList.remove('scrolled');
        // Only transparent if on the homepage header (which starts transparent)
        if (header.dataset.transparent === 'true') {
          header.classList.replace('bg-primary-bg/95', 'bg-transparent');
          header.classList.replace('text-forest-green', 'text-white');
        }
      }
    });
  }

  // Tabs Logic for Programs Page
  const tabBtns = document.querySelectorAll('.tab-btn');
  const tabContents = document.querySelectorAll('.tab-content');

  if (tabBtns.length > 0) {
    tabBtns.forEach(btn => {
      btn.addEventListener('click', () => {
        // Remove active class from all
        tabBtns.forEach(b => {
          b.classList.remove('bg-forest-green', 'text-white');
          b.classList.add('bg-secondary-bg', 'text-text-dark');
        });
        tabContents.forEach(c => c.classList.add('hidden'));

        // Add active class to clicked
        btn.classList.remove('bg-secondary-bg', 'text-text-dark');
        btn.classList.add('bg-forest-green', 'text-white');
        const targetId = btn.getAttribute('data-target');
        document.getElementById(targetId).classList.remove('hidden');
      });
    });
  }
});
