const mix = require('laravel-mix');
const path = require('path');

mix.js('resources/js/app.js', 'public/js')
   .sass('resources/sass/app.scss', 'public/css', {
       sassOptions: {
           includePaths: [
               'node_modules/bootstrap/scss',
               'node_modules/bootstrap-dark-5/scss'
           ]
       }
   });
