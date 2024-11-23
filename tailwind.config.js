/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./assets/**/*.js",
    "./templates/**/*.html.twig",
  ],
  theme: {
    extend: {
      fontFamily: {
        medieval: ['"MedievalSharp"', 'cursive']
      },

      colors: {
        primary: '#f6eccf',
        pastel: '#c4c4a5',
        gold: '#c7aa5f'
      }
    },
  },
  plugins: [],
}

