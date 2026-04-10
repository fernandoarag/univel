"use strict";

const heroSlide = new Swiper(".s-hero__slide", {
	slidesPerView: 1,
	speed: 1200,
	autoHeight: true,
	watchOverflow: true,
	navigation: {
		nextEl: ".s-hero__slidecontrol__button--next",
		prevEl: ".s-hero__slidecontrol__button--prev",
	},
	pagination: {
		el: ".s-hero__bullets",
	},
});

const postsSlide = new Swiper(".s-blog__slide", {
	slidesPerView: "auto",
	speed: 1200,
	spaceBetween: 32,
	autoHeight: true,
	pagination: {
		el: ".s-blog__bullets",
	},
	navigation: {
		nextEl: ".s-blog__slidecontrol__button--next",
		prevEl: ".s-blog__slidecontrol__button--prev",
	},
});

document.addEventListener('DOMContentLoaded', () => {
	const imagesContainer = document.querySelector('.s-structure__images');
	const pictures = Array.from(imagesContainer.querySelectorAll('picture[data-type="picture"]'));

	let currentIndex = 0;

	const shuffleImages = () => {

		const shuffledIndexes = shuffleArray(pictures.map((_, index) => index + 1));

		pictures.forEach((picture, index) => {
			picture.style.order = shuffledIndexes[index];
		});
	};

	const shuffleArray = (array) => {
		for (let i = array.length - 1; i > 0; i--) {
			if (i !== 6) {
				const j = Math.floor(Math.random() * (i + 1));
				[array[i], array[j]] = [array[j], array[i]];
			}
		}
		return array;
	};

	setInterval(shuffleImages, 5000);

	shuffleImages();
});

// AJAX search
const data = Array.from(document.querySelectorAll('.s-search__result__link'));
const searchButton = document.getElementById('busca');
const clearField = document.querySelector('.s-search__buttonclean');

const levenshteinDistance = (a, b) => {
	const matrix = [];

	for (let i = 0; i <= b.length; i++) {
		matrix[i] = [i];
	}

	for (let j = 0; j <= a.length; j++) {
		matrix[0][j] = j;
	}

	for (let i = 1; i <= b.length; i++) {
		for (let j = 1; j <= a.length; j++) {
			if (b.charAt(i - 1) === a.charAt(j - 1)) {
				matrix[i][j] = matrix[i - 1][j - 1];
			} else {
				matrix[i][j] = Math.min(
					matrix[i - 1][j - 1] + 1,
					matrix[i][j - 1] + 1,
					matrix[i - 1][j] + 1
				);
			}
		}
	}

	return matrix[b.length][a.length];
};

const createRegexPattern = (query) => {
	const variations = {
		'a': '[aáãâä]',
		'e': '[eéêë]',
		'i': '[iíîï]',
		'o': '[oóõôö]',
		'u': '[uúûü]',
		'c': '[cç]',
	};

	let pattern = query.split('').map(char => variations[char] || char).join('.*');
	return new RegExp(pattern, 'i');
};

const search = () => {
	clearField.classList.add('active');
	const query = searchButton.value.toLowerCase();

	if (query === '') {
		data.forEach(item => item.classList.remove('active'));
		return;
	}

	const regex = createRegexPattern(query);

	data.forEach(item => {
		const text = item.textContent.toLowerCase();
		if (regex.test(text)) {
			item.classList.add('active');
		} else {
			const distance = levenshteinDistance(query, text);
			if (distance <= 3) {
				item.classList.add('active');
			} else {
				item.classList.remove('active');
			}
		}
	});
};

searchButton.addEventListener('input', search);

clearField.addEventListener('click', () => {
	searchButton.value = '';
	data.map(item => item.classList.remove('active'))
	clearField.classList.remove('active');
})

//limitando os cursos
const getRandomItems = (array, numItems) => {
	const shuffled = array.sort(() => 0.5 - Math.random());
	return shuffled.slice(0, numItems);
};

const cardData = Array.from(document.querySelectorAll('.s-univel__card'));
const randomItems = getRandomItems(cardData, 4);
const list = document.querySelector('.s-univel__list');

list.innerHTML = '';
randomItems.forEach(item => {
	list.appendChild(item);
});

setInterval(() => {
	list.innerHTML = '';
	const newItems = getRandomItems(cardData, 4);
	newItems.forEach(item => {
		list.appendChild(item);
	});
}, 10000)
