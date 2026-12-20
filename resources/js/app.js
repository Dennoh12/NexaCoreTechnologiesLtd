import './bootstrap';
import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';
import { initChat } from './chat';

window.Alpine = Alpine;
window.Chart  = Chart;
window.initChat = initChat;

Alpine.start();

// Flash message auto-dismiss
document.addEventListener('DOMContentLoaded', () => {
    const flashes = document.querySelectorAll('[data-flash]');
    flashes.forEach(el => {
        setTimeout(() => {
            el.style.transition = 'opacity 0.5s';
            el.style.opacity    = '0';
            setTimeout(() => el.remove(), 500);
        }, 5000);
    });

    // Confirm delete dialogs
    document.querySelectorAll('[data-confirm]').forEach(btn => {
        btn.addEventListener('click', e => {
            const msg = btn.dataset.confirm || 'Are you sure you want to delete this?';
            if (!confirm(msg)) e.preventDefault();
        });
    });
});
