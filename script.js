// script.js
document.addEventListener('DOMContentLoaded', () => {
    // === HERO SLIDER WITH NEXT/PREV, PAGINATION, AUTOPLAY ===
    try {
        const swiper = new Swiper('.hero-swiper', {
            loop: true,                    // Vòng lặp
            autoplay: {
                delay: 4000,               // 4 giây/slide
                disableOnInteraction: false,
            },
            speed: 800,                    // Hiệu ứng mượt
            effect: 'fade',                // Hiệu ứng fade (giống Figma)
            fadeEffect: { crossFade: true },

            // Nút điều hướng
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },

            // Chấm tròn
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
                dynamicBullets: true,
            },

            // Responsive
            breakpoints: {
                768: { slidesPerView: 1 },
            }
        });

        console.log('Hero slider initialized');
    } catch (err) {
        console.error('Swiper error:', err);
    }
});