import Alpine from 'alpinejs';

if (!window.Alpine) {
    window.Alpine = Alpine;
}

if (!window.__alpine_started) {
    window.__alpine_started = true;
    if (!document.querySelector('script[src*="alpinejs"]')) {
        Alpine.start();
    }
}
