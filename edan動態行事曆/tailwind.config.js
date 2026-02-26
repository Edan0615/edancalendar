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
        'pearl': {
          DEFAULT: '#FFFFFF',
          'soft': '#F8F9FA',
          'shimmer': '#F3F4F6',
        },
        'luxury': {
          'gold': '#D4AF37',
          'gold-light': '#F1E5AC',
          'gray': '#333333',
          'gray-deep': '#1F2937',
        },
      },
      backgroundImage: {
        'luxury-gradient': 'linear-gradient(135deg, #FFFFFF 0%, #F8F9FA 100%)',
        'gold-shimmer': 'linear-gradient(90deg, transparent, rgba(212, 175, 55, 0.1), transparent)',
      },
      boxShadow: {
        'soft-pearl': '0 10px 30px -5px rgba(0, 0, 0, 0.05), 0 5px 15px -5px rgba(0, 0, 0, 0.03)',
        'luxury-glow': '0 0 20px rgba(212, 175, 55, 0.15)',
      },
      backdropBlur: {
        'luxury': '20px',
      }
    },
  },
  plugins: [],
}
