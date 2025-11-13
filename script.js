
document.addEventListener('DOMContentLoaded', () => {
    // === HERO SLIDER WITH NEXT/PREV, PAGINATION, AUTOPLAY ===
    try {
        const swiper = new Swiper('.hero-swiper', {
            loop: true,                    
            autoplay: {
                delay: 4000,               
                disableOnInteraction: false,
            },
            speed: 800,                    
            effect: 'fade',               
            fadeEffect: { crossFade: true },

          
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },

         
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
                dynamicBullets: true,
            },

           
            breakpoints: {
                768: { slidesPerView: 1 },
            }
        });

        console.log('Hero slider initialized');
    } catch (err) {
        console.error('Swiper error:', err);
    }
});