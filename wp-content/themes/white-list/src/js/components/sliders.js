// import Swiper JS
import Swiper from 'swiper';
import { Navigation, Pagination } from 'swiper/modules'
// import Swiper styles
import 'swiper/css';

export const clientSlider = () => {
	new Swiper('.js-client-slider', {
		modules: [ Navigation ],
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

export const newsSlider = () => {
	new Swiper('.js-news-slider', {
		modules: [ Navigation ],
		slidesPerView: 2.5,
		spaceBetween: 16,
		navigation: {
			nextEl: '.news-swiper-button-next',
			prevEl: '.news-swiper-button-prev',
		},
		breakpoints: {
			1200: {
				spaceBetween: 24,
				slidesPerView: 3.5,
			},
		}
	});
}
export const newsSliderv2 = () => {
	new Swiper('.js-news-slider-v2', {
		modules: [ Navigation ],
		slidesPerView: 1.1,
		spaceBetween: 16,
		navigation: {
			nextEl: '.news-v2-swiper-button-next',
			prevEl: '.news-v2-swiper-button-prev',
		},
		breakpoints: {
			1200: {
				spaceBetween: 24,
				slidesPerView: 3,
			},
			430: {
				spaceBetween: 16,
				slidesPerView: 2.2,
			},
		}
	});
}

export const demosSlider = () => {
	new Swiper('.js-demo-slider', {
		modules: [ Navigation ],
		slidesPerView: 1.3,
		spaceBetween: 16,
		navigation: {
			nextEl: '.demo-swiper-button-next',
			prevEl: '.demo-swiper-button-prev',
		},
		breakpoints: {
			1370: {
				spaceBetween: 24,
				slidesPerView: 4,
			},
			1270: {
				spaceBetween: 16,
				slidesPerView: 3,
			},
			991: {
				slidesPerView: 2.5,
			},
			768: {
				slidesPerView: 1.5,
			},
		}
	});
}

export const blocksSlider = () => {
	new Swiper('.js-blocks-slider', {
		modules: [ Navigation ],
		slidesPerView: 1.3,
		spaceBetween: 16,
		navigation: {
			nextEl: '.demo-swiper-button-next',
			prevEl: '.demo-swiper-button-prev',
		},
		breakpoints: {
			1370: {
				spaceBetween: 24,
				slidesPerView: 4,
			},
			1270: {
				spaceBetween: 16,
				slidesPerView: 3,
			},
			991: {
				slidesPerView: 2.5,
			},
			768: {
				slidesPerView: 1.5,
			},
		}
	});
}
