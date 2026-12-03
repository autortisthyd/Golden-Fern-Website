tailwind.config = {
  theme: {
    extend: {
      colors: {
        'primary-bg': '#FAF7F0',
        'secondary-bg': '#F0EAD8',
        'forest-green': '#12352B',
        'warm-gold': '#C9A24B',
        'text-dark': '#2A2A28',

        // Second set of names, used by the template-*.php pages ported from the
        // golden-fern-theme build. Same family, slightly different values —
        // kept as-is rather than remapped onto the names above so those pages
        // render exactly as they were designed.
        offwhite: '#FAF6ED',
        'offwhite-alt': '#F3EEE2',
        forest: '#16453A',
        'forest-dark': '#0E2E27',
        gold: '#C9A227',
        'gold-light': '#E4C766',
        ink: '#2B332F',
      },
      fontFamily: {
        serif: ['Fraunces', 'serif'],
        sans: ['Nunito', 'sans-serif'],
      },
      boxShadow: {
        soft: '0 4px 20px rgba(22, 69, 58, 0.08)',
        lift: '0 12px 32px rgba(22, 69, 58, 0.14)',
      },
      transitionTimingFunction: {
        'organic': 'cubic-bezier(0.25, 0.1, 0.25, 1)',
      }
    }
  }
}
