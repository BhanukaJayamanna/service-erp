import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// Global date formatting utility
window.formatDate = function(date, format = 'Y/m/d') {
    if (!date) return '';
    
    const d = new Date(date);
    if (isNaN(d.getTime())) return '';
    
    const year = d.getFullYear();
    const month = String(d.getMonth() + 1).padStart(2, '0');
    const day = String(d.getDate()).padStart(2, '0');
    
    switch (format) {
        case 'Y/m/d':
            return `${year}/${month}/${day}`;
        case 'Y-m-d':
            return `${year}-${month}-${day}`;
        default:
            return `${year}/${month}/${day}`;
    }
};

// Set default date format for all date inputs
document.addEventListener('DOMContentLoaded', function() {
    const dateInputs = document.querySelectorAll('input[type="date"]');
    dateInputs.forEach(input => {
        if (!input.hasAttribute('placeholder')) {
            input.setAttribute('placeholder', 'yyyy/mm/dd');
        }
    });
});
