import './grid.js';
import './charts.js';

// Configuration globale pour simplifier les requêtes Fetch asynchrones
window.MinesAPI = {
    getHeaders() {
        const tokenMeta = document.querySelector('meta[name="csrf-token"]');
        return {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': tokenMeta ? tokenMeta.getAttribute('content') : ''
        };
    },

    // Déclencheur global de notifications Toast Alpine.js
    toast(text, isError = false) {
        window.dispatchEvent(new CustomEvent('toast', {
            detail: { text: text, isError: isError }
        }));
    }
};