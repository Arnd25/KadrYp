
document.addEventListener('DOMContentLoaded', () => {
    const gallery = document.getElementById('hall-gallery');

    if (!gallery) return;

    const mainImage = gallery.querySelector('#hall-main-image');
    const thumbnails = gallery.querySelectorAll('.hall-thumbnail');

    if (!mainImage) return;

    thumbnails.forEach(button => {
        button.addEventListener('click', () => {
            const image = button.dataset.image;

            if (!image) return;

            if (mainImage.src === new URL(image, window.location.origin).href) {
                return;
            }

            mainImage.style.opacity = '0';

            const newImage = new Image();

            newImage.onload = () => {
                mainImage.src = image;
                mainImage.style.opacity = '1';
            };

            newImage.onerror = () => {
                mainImage.style.opacity = '1';
            };

            newImage.src = image;

            thumbnails.forEach(item => {
                item.classList.remove(
                    'ring-2',
                    'ring-[#32287E]',
                    'ring-offset-2',
                    'ring-offset-[#F7F7F4]'
                );

                item.classList.add('opacity-65');
                item.setAttribute('aria-pressed', 'false');
            });

            button.classList.remove('opacity-65');

            button.classList.add(
                'ring-2',
                'ring-[#32287E]',
                'ring-offset-2',
                'ring-offset-[#F7F7F4]'
            );

            button.setAttribute('aria-pressed', 'true');
        });
    });
});
