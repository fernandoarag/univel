"use strict";

const postsSlide = new Swiper(".s-related__slide", {
	slidesPerView: "auto",
	autoHeight: true,
	speed: 1200,
	spaceBetween: 32,
	pagination: {
		el: ".s-related__bullets",
	},
	navigation: {
		nextEl: ".s-related__slidecontrol__button--next",
		prevEl: ".s-related__slidecontrol__button--prev",
	},
});
