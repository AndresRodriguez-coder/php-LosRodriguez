// service-worker.js - Controla el funcionamiento offline
const CACHE_NAME = 'maquinaria-app-v1';
const STATIC_CACHE = 'static-v1';
const DYNAMIC_CACHE = 'dynamic-v1';
// Archivos a cachear al instalar la PWA
const STATIC_FILES = [
'/',
'/index.php',
'/dashboard.php',
'/maquinaria/index.php',
'/assets/css/bootstrap.min.css',
'/assets/js/app.js',
'/assets/icons/icon-192.png',
'/offline.html'
];
// Instalación del Service Worker
self.addEventListener('install', event => {
console.log('Service Worker instalado');
