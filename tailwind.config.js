import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
// tailwind.config.js
export default {
  theme: {
    extend: {
      colors: {
        'ulan-pink-light': '#FFF5F7', // Untuk Background
        'ulan-pink': '#FF8EAD',       // Warna Utama (Brand)
        'ulan-pink-dark': '#E06A8B',  // Untuk Hover tombol
      },
    },
  },
};
