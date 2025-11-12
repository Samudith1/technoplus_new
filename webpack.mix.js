const mix = require('laravel-mix');

mix
  .js('resources/js/app.js', 'public/js')
  .js('resources/js/header.js', 'public/js')   // ← this line
  .js('resources/js/home.js', 'public/js')
  .postCss('resources/css/Header.css', 'public/css')
  .postCss('resources/css/Footer.css', 'public/css')
  .postCss('resources/css/app.css', 'public/css')
  .postCss('resources/css/home.css', 'public/css');
