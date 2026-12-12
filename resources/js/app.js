import IMask from 'imask';
import './hall';

function initPhoneMasks() {
    document.querySelectorAll('[data-mask="phone"]').forEach((input) => {
        if (input.dataset.maskInitialized) return;

        const mask = IMask(input, {
            mask: '+{7} (000) 000-00-00',
        });

        input.dataset.maskInitialized = 'true';

        input.addEventListener('input', () => {
            input.dispatchEvent(new Event('input', { bubbles: true }));
        });
    });
}

document.addEventListener('DOMContentLoaded', initPhoneMasks);

document.addEventListener('livewire:navigated', initPhoneMasks);

document.addEventListener('livewire:init', () => {
    initPhoneMasks();

    Livewire.hook('morph.added', ({ el }) => {
        if (el.matches?.('[data-mask="phone"]')) {
            initPhoneMasks();
        }

        el.querySelectorAll?.('[data-mask="phone"]').forEach(() => {
            initPhoneMasks();
        });
    });
});
