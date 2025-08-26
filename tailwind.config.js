/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
      "./resources/**/*.blade.php",
      "./resources/**/*.js",
      "./resources/**/*.vue",
    ],
    theme: {
        extend: {
            colors: {
                red_plaza: '#BA171F',
                yellow_plaza: '#F4DA34',
                blue_plaza: '#372E66',
            },
        },
    },
    plugins: [],
  }




