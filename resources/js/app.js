import Alpine from 'alpinejs';

document.addEventListener('DOMContentLoaded', () => {
    if (!window.Alpine && !window.Livewire && !document.querySelector('[wire\\:id]')) {
        window.Alpine = Alpine;
        Alpine.start();
    }
});


