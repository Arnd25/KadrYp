import IMask from 'imask';

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-mask="phone"]').forEach((input) => {
        IMask(input, {
            mask: '+{7} (000) 000-00-00'
        });
    });
});
