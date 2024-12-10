/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./assets/**/*.js",
    "./templates/**/*.html.twig",
  ],
  theme: {
    extend: {
      fontFamily: {
        medieval: ['"MedievalSharp"', 'cursive'],
        montserrat: ['"Montserrat"', 'cursive'],
        truculenta: ['"Truculenta"', 'cursive'],
      },
      colors: {
        primary: '#f6eccf',
        pastel: '#c4c4a5',
        gold: '#c7aa5f',
        almond_pastel: '#FEF0CB',
        dark_blue: '#0D234B',
        dark_gold: '#B79629',
        burgundy_red: '#540321'
      },
      boxShadow: {
        'map-button': '2px 4px 0px 0px rgba(0, 0, 0, 0.77)',
      },
      screens: {
        'max-h700': { 'raw': '(max-height: 700px)' },
        'min-h800': { 'raw': '(min-height: 800px)' },
      },
      height: {
        'mobile-landing-page-height': 'calc(100vh - 8rem)',
        'md-landing-page-height': 'calc(100vh - 4rem)',
      },
    },
  },
  plugins: [
    require('tailwind-scrollbar')
  ],
}

