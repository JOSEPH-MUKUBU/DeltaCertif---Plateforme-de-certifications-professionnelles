/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        "./assets/**/*.js",
        "./templates/**/*.html.twig",
    ],
    darkMode: 'class',
    theme: {
        extend: {
            colors: {
                deltablue: {
                    50: '#eff6ff',
                    100: '#dbeafe',
                    200: '#bfdbfe',
                    300: '#93c5fd',
                    400: '#60a5fa',
                    500: '#2563eb', // Couleur primaire
                    600: '#1d4ed8',
                    700: '#1e40af',
                    800: '#1e3a8a',
                    900: '#1e3a8a',
                },
                deltaorange: {
                    50: '#fff7ed',
                    100: '#ffedd5',
                    200: '#fed7aa',
                    300: '#fdba74',
                    400: '#fb923c',
                    500: '#f59e0b', // Couleur accent
                    600: '#ea580c',
                    700: '#c2410c',
                    800: '#9a3412',
                    900: '#7c2d12',
                },
                success: {
                    500: '#10b981',
                },
                textgray: {
                    500: '#475569',
                }
            },
            fontFamily: {
                sans: ['Inter', 'system-ui', 'sans-serif'],
                body: ['Source Sans Pro', 'system-ui', 'sans-serif'],
                mono: ['JetBrains Mono', 'monospace'],
            },
            fontSize: {
                'xs': '0.75rem',    // 12px
                'sm': '0.875rem',   // 14px
                'base': '1rem',     // 16px
                'lg': '1.25rem',    // 20px
                'xl': '1.5625rem',  // 25px
                '2xl': '1.9375rem', // 31px
                '3xl': '2.4375rem', // 39px
                '4xl': '3rem',      // 48px
            },
            borderRadius: {
                'card': '12px',
                'button': '8px',
            },
            boxShadow: {
                'card': '0 4px 6px -1px rgba(0, 0, 0, 0.1)',
                'card-hover': '0 10px 15px -3px rgba(0, 0, 0, 0.1)',
            },
            screens: {
                'mobile': { 'max': '640px' },
                'tablet': { 'min': '640px', 'max': '1024px' },
                'desktop': { 'min': '1024px', 'max': '1280px' },
                'large': { 'min': '1280px' },
            },
        },
    },
    plugins: [
        require('@tailwindcss/forms'),
        require('@tailwindcss/typography'),
    ],
}
