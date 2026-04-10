'use strict';

const postsSlide = new Swiper(".s-videos__slide", {
	slidesPerView: "auto",
	autoHeight: true,
	speed: 1200,
	spaceBetween: 32,
	pagination: {
		el: ".s-videos__bullets",
	},
	navigation: {
		nextEl: ".s-videos__slidecontrol__button--next",
		prevEl: ".s-videos__slidecontrol__button--prev",
	},
});

const instagramFeed = new Swiper(".s-instagram__feed", {
	slidesPerView: "auto",
	speed: 1200,
	autoHeight: true,
	spaceBetween: 32,
	pagination: {
		el: ".s-instagram__bullets",
	},
	navigation: {
		nextEl: ".s-instagram__slidecontrol__button--next",
		prevEl: ".s-instagram__slidecontrol__button--prev",
	},
});
