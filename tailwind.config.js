export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  darkMode: 'class',
  theme: {
        extend: {
            animation: {
                'typing': 'typing 3s steps(30, end), blink-caret 0.5s step-end infinite',
            },
            colors: {
                'primary': '#006B84',
                'secondary': '#006B84',
            },
            backgroundImage: {
                'gradient-overlay': 'linear-gradient(to right, rgba(59, 130, 246, 0.2), rgba(147, 51, 234, 0.2))',
            }
        },
    },
  plugins: [],
}

