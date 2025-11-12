import { defineConfig } from 'vite'
import laravel from 'laravel-vite-plugin'

export default defineConfig({
  plugins: [
    laravel({
      input: [
        'resources/css/Header.css',
        'resources/css/Footer.css',
        'resources/css/home.css',
        'resources/js/app.js',
        'resources/js/header.js',
        'resources/js/home.js',
      ],
      refresh: true,
    }),
  ],
})
