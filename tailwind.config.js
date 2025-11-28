/** @type {import('tailwindcss').Config} */
module.exports = {
  content: ['./**/*.php','./**/*.html','./src/**/*.{js,css}'],
  theme: {
    extend: {
      colors: {
        primary: '#4CAF50',
        'primary-light': '#8BC34A',
        dark: '#1B5E20',
        accent: '#AED581'
      }
    }
  },
  plugins: []
}
