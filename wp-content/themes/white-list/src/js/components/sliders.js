// import Swiper JS
import Swiper from 'swiper';
import { EffectFade, Navigation, Pagination, Autoplay } from 'swiper/modules'
// import Swiper styles
import 'swiper/css';
import 'swiper/css/effect-fade';

export const clientSlider = () => {
	new Swiper('.js-client-slider', {
		modules: [Navigation, Autoplay],
		slidesPerView: 3,
		spaceBetween: 16,
		loop: true,
		speed: 5000,
		allowTouchMove: false,
		autoplay: {
			delay: 0,
			disableOnInteraction: false,
		},
		// If we need pagination
		pagination: {
			el: '.swiper-pagination',
		},
		breakpoints: {
			// when window width is >= 320px
			1200: {
				slidesPerView: 6,
				spaceBetween: 66,
			},
			768: {
				slidesPerView: 4,
			},
		}
	});
}

export const newsSlider = () => {
	new Swiper('.js-news-slider', {
		modules: [Navigation],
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
		modules: [Navigation],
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
	 const sliderEl = document.querySelector('.js-demo-slider');

    if (!sliderEl) return;

    const slides = sliderEl.querySelectorAll('.swiper-slide');
    const slidesCount = slides.length;

    // default config
    let desktopSlides = 4;

    if (slidesCount <= 3) {
        desktopSlides = slidesCount;
	}

	new Swiper('.js-demo-slider', {
		modules: [Navigation],
		slidesPerView: 1.3,
		spaceBetween: 16,
		navigation: {
			nextEl: '.demo-swiper-button-next',
			prevEl: '.demo-swiper-button-prev',
		},
		breakpoints: {
			1370: {
                spaceBetween: 24,
                slidesPerView: desktopSlides,
            },
            1270: {
                spaceBetween: 16,
                slidesPerView: Math.min(desktopSlides, 3),
            },
            991: {
                slidesPerView: Math.min(desktopSlides, 2.5),
            },
            768: {
                slidesPerView: 1.5,
            },
		}
	});
}

export const blocksSlider = () => {
	new Swiper('.js-blocks-slider', {
		modules: [Navigation],
		slidesPerView: 1.3,
		spaceBetween: 16,
		navigation: {
			nextEl: '.blocks-swiper-button-next',
			prevEl: '.blocks-swiper-button-prev',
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

export const fadeSlider = () => {
	const sliders = document.querySelectorAll('.js-fade-slider');

	sliders.forEach(sliderEl => {
		const swiper = new Swiper(sliderEl, {
			modules: [EffectFade],
			effect: 'fade',
			fadeEffect: {
				crossFade: true
			},
			speed: 1000,
			autoHeight: true,
		});

		if (window.innerWidth < 991) {
			const btnsContainer = sliderEl.parentElement.querySelector('.js-fade-slider-btns');
			if (btnsContainer) {
				new Swiper(btnsContainer, {
					slidesPerView: 'auto',
					spaceBetween: 8,
				});
			}
		}

		const buttons = sliderEl.parentElement.querySelectorAll('.js-fade-slider-button');
		buttons.forEach(btn => {
			btn.addEventListener('click', () => {
				const targetIndex = parseInt(btn.getAttribute('data-slide'), 10);
				swiper.slideTo(targetIndex);
			});
		});
	});
}


export const rewardsSlider = () => {
	new Swiper('.js-rewards-slider', {
		modules: [Navigation],
		slidesPerView: 1.3,
		spaceBetween: 16,
		navigation: {
			nextEl: '.rewards-swiper-button-next',
			prevEl: '.rewards-swiper-button-prev',
		},
		breakpoints: {
			1370: {
				spaceBetween: 24,
				slidesPerView: 4.5,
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
