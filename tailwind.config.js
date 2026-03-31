/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.jsx",
    "./resources/views/**/*.blade.php",           // redondant mais utile
    "./storage/framework/views/*.php",             // ← CRUCIAL pour les classes dans les vues compilées
    "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php", // pour la pagination
  ],
  theme: {
    extend: {
      fontFamily: {
        sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
      },
      colors: {
        primary: 'var(--bs-primary)',
      },
      borderRadius: {
        '4xl': '2rem',
        '5xl': '2.5rem',
      },
    },
  },
  plugins: [],
}