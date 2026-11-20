import Swiper from 'swiper';
import { Autoplay } from 'swiper/modules';
import 'swiper/css';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

const floofersSwiper = new Swiper('.floofers-swiper', {
    modules: [Autoplay],

    loop: true,
    slidesPerView: 'auto',
    spaceBetween: 16,
    speed: 4500,

    autoplay: {
        delay: 0,
        disableOnInteraction: false,
        pauseOnMouseEnter: true,
        waitForTransition: false,
    },

    breakpoints: {
        768: {
            spaceBetween: 20,
        },
        1024: {
            spaceBetween: 24,
        },
    },
});
