// import Swiper JS
import Swiper from 'swiper';
import { Navigation, Pagination } from 'swiper/modules'
// import Swiper styles
import 'swiper/css';

export const clientSlider = () => {
	new Swiper('.js-client-slider', {
		modules: [ Pagination ],
		slidesPerView: 3.5,
		spaceBetween: 16,
		// If we need pagination
		pagination: {
			el: '.swiper-pagination',
		},
		breakpoints: {
			// when window width is >= 320px
			1200: {
				slidesPerView: 6.5,
				spaceBetween: 66,
			},
			768: {
				slidesPerView: 4.5,
			},
		}
	});
}
