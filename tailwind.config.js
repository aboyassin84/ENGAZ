const navy = {
    50: '#f1f6fa', 100: '#e0eaf3', 200: '#c3d5e6', 300: '#97b4d0', 400: '#6189b0',
    500: '#2f6093', 600: '#1d4a78', 700: '#163b61', 800: '#112d4b', 900: '#0a1c33',
};
const teal = {
    50: '#effaf6', 100: '#d8f2e9', 200: '#b2e4d5', 300: '#7fcfb9', 400: '#46b397',
    500: '#23967b', 600: '#177864', 700: '#146052', 800: '#134d43', 900: '#0f3f38',
};

export default {
    content: [
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],
    theme: {
        extend: {
            fontFamily: { sans: ['Cairo', 'system-ui', 'sans-serif'] },
            colors: { blue: navy, indigo: navy, purple: teal },
        },
    },
    plugins: [],
};
