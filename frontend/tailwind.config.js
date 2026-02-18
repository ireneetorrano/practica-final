/** @type {import('tailwindcss').Config} */
module.exports = {
  content: ["./src/**/*.{html,ts}"],
  theme: {
    extend: {
      colors: {
        primary: "#00BFA5",
        secondary: "#E91E63",
        accent: "#FFC107",
        text: "#333333",
        bg: "#f4f7f6",
        card: "#ffffff",
      },
      fontFamily: {
        sans: ["Segoe UI", "Tahoma", "Geneva", "Verdana", "sans-serif"],
      },
    },
  },
  plugins: [],
};
