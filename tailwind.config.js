module.exports = {
    purge: [
        './resources/views/**/*.blade.php',
        './resources/css/**/*.css',
        './resources/js/**/*.vue'
    ],
    variants: {},
    theme: {
        pagination: theme => ({
            // color: theme('colors.teal.600'),
            wrapper: 'flex justify-center rounded',
            link: 'border p-3 border-r bg-white mt-3'
        })
    },
    plugins: [
        require('@tailwindcss/ui'),
        require('tailwindcss-plugins/pagination'),
    ]
};
