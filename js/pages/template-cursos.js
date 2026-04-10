"use strict";

const futureSlide = new Swiper(".s-future__slide", {
	slidesPerView: "auto",
	speed: 1200,
	spaceBetween: 32,
	pagination: {
		el: ".s-future__bullets",
	},
	navigation: {
		nextEl: ".s-future__slidecontrol__button--next",
		prevEl: ".s-future__slidecontrol__button--prev",
	},
});

const postsSlide = new Swiper(".s-blog__slide", {
	slidesPerView: "auto",
	speed: 1200,
	spaceBetween: 32,
	pagination: {
		el: ".s-blog__bullets",
	},
	navigation: {
		nextEl: ".s-blog__slidecontrol__button--next",
		prevEl: ".s-blog__slidecontrol__button--prev",
	},
});

const slideGallery = new Swiper(".gallery-modal__slide", {
	slidesPerView: 1,
	spaceBetween: 32,
	speed: 1200,
	pagination: {
		el: ".gallery-modal__pagination",
		type: "fraction",
		formatFractionCurrent: function (number) {
			return ("0" + number).slice(-2);
		},
		formatFractionTotal: function (number) {
			return ("0" + number).slice(-2);
		},
		renderFraction: function (currentClass, totalClass) {
			return (
				'<span class="' +
				currentClass +
				'"></span>' +
				" de " +
				'<span class="' +
				totalClass +
				'"></span>'
			);
		},
	},
	navigation: {
		nextEl: ".gallery-modal__button--next",
		prevEl: ".gallery-modal__button--prev",
	},
	observer: true,
});

const aboutItens = document.querySelectorAll(".s-about__item");

aboutItens[0].classList.add('s-about__item--active')

aboutItens.forEach((item, index) => {
	item.addEventListener("click", () => {
		aboutItens.forEach((i) => i.classList.remove("s-about__item--active"));
		aboutItens[index].classList.add("s-about__item--active");
	});
});

const allQuestions = document.querySelectorAll(".s-faq__question");
allQuestions[0].classList.add("s-faq__question--active");

allQuestions.forEach((question, index) => {
	question.addEventListener("click", () => {
		if (!question.classList.contains("s-faq__question--active")) {
			allQuestions[index].classList.add("s-faq__question--active");
		} else {
			allQuestions[index].classList.remove("s-faq__question--active");
		}
	});
});

//gallery
const getAllPhotos = Array.from(document.querySelectorAll(".s-gallery__photo"));

if (getAllPhotos.length > 0) {

	getAllPhotos[0].classList.add("s-gallery__photo--highlight");

	const photosGallery = document.querySelector(".s-gallery__content")
	photosGallery.innerHTML = '';
	for (let i = 0; i < 5; i++) {
		photosGallery.append(getAllPhotos[i])
	}


	const slideGridContainer = document.querySelector(
		".gallery-modal__grid .container"
	);
	const slideGrid = document.querySelector(".gallery-modal__grid");
	const getAllGalleryImages = document.querySelectorAll(
		".gallery-modal__grid picture"
	);
	const slideGalleryWrapper = document.querySelector(
		".gallery-modal__slide .swiper-wrapper"
	);
	const slideCloseButton = document.querySelector(".gallery-modal__closebutton");
	const galleryHeader = document.querySelector(".gallery-modal__header");
	const gallerySliderWrapper = document.querySelector(
		".gallery-modal__slidewrapper"
	);

	const createSlide = () => {
		const createSwiperSlide = document.createElement("div");
		createSwiperSlide.className = "swiper-slide";
		return createSwiperSlide;
	};

	const populateSlideGallery = () => {
		getAllGalleryImages.forEach((image) => {
			const slide = createSlide();
			slide.innerHTML = image.outerHTML;
			slideGalleryWrapper.appendChild(slide);
		});
		slideGridContainer.innerHTML = "";
		galleryHeader.style.display = "none";
		slideGrid.style.display = "none";
		gallerySliderWrapper.classList.add("show");
	};

	getAllGalleryImages.forEach((image, index) => {
		image.addEventListener("click", () => {
			slideGallery.activeIndex = index;
			populateSlideGallery();
		});
	});

	slideCloseButton.addEventListener("click", () => {
		slideGalleryWrapper.innerHTML = "";
		getAllGalleryImages.forEach((image) => {
			slideGridContainer.appendChild(image);
		});
		galleryHeader.style.display = "block";
		slideGrid.style.display = "grid";
		gallerySliderWrapper.classList.remove("show");
	});

	const gallery = document.querySelector(".s-gallery");
	const closeGallery = () => {
		document.querySelector("header").style.display = "block";
		document.querySelector("main").style.display = "block";
		document.querySelector("footer").style.display = "block";
		document.querySelector(".gallery-modal").style.display = "none";
		document.querySelector('.menu-anchor').style.display = "block";
		window.scrollTo({
			top: gallery.getBoundingClientRect().top - 200,
			behavior: "smooth",
		});

	};

	const openGallery = () => {
		document.querySelector("header").style.display = "none";
		document.querySelector("main").style.display = "none";
		document.querySelector("footer").style.display = "none";
		document.querySelector(".gallery-modal").style.display = "block";
		document.querySelector('.menu-anchor').style.display = "none";

		window.scrollTo({
			top: 0,
			behavior: "smooth",
		});
	};

	const galleryCloseButton = document.querySelector(".gallery-modal__back");
	galleryCloseButton.addEventListener("click", closeGallery);

	const galleryOpenButton = document.querySelector(".s-gallery__button");
	galleryOpenButton.addEventListener("click", openGallery);
}

//achor buttons
const getAllSectionTitles = document.querySelectorAll("main h2");
const anchorList = document.querySelector(".menu-anchor__list");

const handleHorizontalScroll = (button) => {
	const buttonPosition = button.getBoundingClientRect();
	const listPosition = button.parentElement.getBoundingClientRect();
	const distanceFromVisibleArea =
		buttonPosition.left + anchorList.scrollLeft - listPosition.left;
	anchorList.scrollTo({
		left: distanceFromVisibleArea - 120,
		behavior: "smooth",
	});
};

const createButtonAnchor = (text, distance) => {
	const button = document.createElement("button");
	button.className = "menu-anchor__link";
	button.innerText = text.replace('<br>', ' ');
	button.addEventListener("click", () => {
		const getAllButtons = document.querySelectorAll(".menu-anchor__link");
		getAllButtons[0].className =
			"menu-anchor__link menu-anchor__link--active";
		getAllButtons.forEach((btn) =>
			btn.classList.remove("menu-anchor__link--active")
		);
		button.classList.toggle("menu-anchor__link--active");
		handleHorizontalScroll(button);
		window.scrollTo({
			top: distance - 200,
			behavior: "smooth",
		});
	});
	return button;
};

const getElementDistanceFromTop = (element) => {
	let distance = 0;
	let parent = element;
	while (parent) {
		distance += parent.offsetTop;
		parent = parent.offsetParent;
	}
	return distance;
};

getAllSectionTitles.forEach((title) => {
	const text = title.innerHTML;
	const distance = getElementDistanceFromTop(title);
	const link = createButtonAnchor(text, distance);
	anchorList.appendChild(link);
});

const backtop = document
	.querySelector(".menu-anchor__backtop")
	.addEventListener("click", () => scrollTo({ top: 0, behavior: "smooth" }));
