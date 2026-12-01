/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
    ],
    theme: {
        extend: {
            colors: {
                primary: {
                    50: '#e8f4ff',
                    500: '#3388ff',
                    700: '#1e5aa8',
                },
                success: {
                    50: '#e8f8e8',
                    500: '#1a9850',
                    700: '#157a3f',
                },
                danger: {
                    50: '#ffe8e8',
                    500: '#d73027',
                    700: '#b8220a',
                },
                warning: {
                    50: '#fff8e8',
                    300: '#fee08b',
                    500: '#fc8d59',
                    700: '#e67e50',
                },
            },
            fontFamily: {
                sans: ['-apple-system', 'BlinkMacSystemFont', 'Segoe UI', 'Roboto', 'sans-serif'],
            },
            borderRadius: {
                DEFAULT: '8px',
            },
            boxShadow: {
                sm: '0 1px 2px rgba(0, 0, 0, 0.05)',
                base: '0 2px 8px rgba(0, 0, 0, 0.1)',
                lg: '0 8px 16px rgba(0, 0, 0, 0.15)',
            },
        },
    },
    plugins: [],
};
