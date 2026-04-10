"use strict";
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

//pagination
const paginationStart = (data) => {
	const html = {
		get(element) {
			return document.querySelector(element);
		},
	};

	const perPage = 8;
	const state = {
		page: 1,
		perPage,
		totalPage: Math.ceil(data.length / perPage),
		maxVisibleButtons: 5,
	};

	const scrollToTop = () => {
		scrollTo({
			top: html.get('.s-univel').offsetTop,
			behavior: 'smooth',
		});
	};

	const controls = {
		next() {
			if (state.page < state.totalPage) {
				state.page++;
				update();
			}
		},
		prev() {
			if (state.page > 1) {
				state.page--;
				update();
			}
		},
		goTo(page) {
			page = Math.max(1, Math.min(page, state.totalPage));
			state.page = page;
			update();
		},
		createListeners() {
			html.get('.s-univel__pagination .s-univel__next').addEventListener('click', controls.next);
			html.get('.s-univel__pagination .s-univel__prev').addEventListener('click', controls.prev);
		},
	};

	const list = {
		create(item) {
			html.get('.s-univel__list').appendChild(item);
		},
		update() {
			html.get('.s-univel__list').innerHTML = '';
			const start = (state.page - 1) * state.perPage;
			const end = start + state.perPage;
			data.slice(start, end).forEach(list.create);
		},
	};

	const buttons = {
		create(number) {
			const button = document.createElement('button');
			button.innerHTML = number;
			button.classList.toggle('current', state.page == number);
			button.addEventListener('click', () => controls.goTo(number));
			html.get('.s-univel__pages').appendChild(button);
		},
		update() {
			html.get('.s-univel__pages').innerHTML = '';
			const { maxLeft, maxRight } = buttons.calculateMaxVisible();
			for (let page = maxLeft; page <= maxRight; page++) {
				buttons.create(page);
			}
		},
		calculateMaxVisible() {
			const { maxVisibleButtons, totalPage, page } = state;
			let maxLeft = page - Math.floor(maxVisibleButtons / 2);
			let maxRight = page + Math.floor(maxVisibleButtons / 2);

			if (maxLeft < 1) {
				maxLeft = 1;
				maxRight = maxVisibleButtons;
			}
			if (maxRight > totalPage) {
				maxLeft = totalPage - (maxVisibleButtons - 1);
				maxRight = totalPage;
				if (maxLeft < 1) maxLeft = 1;
			}
			return { maxLeft, maxRight };
		},
	};

	function update() {
		list.update();
		buttons.update();
		scrollToTop();
		html.get('.s-univel__pagination .s-univel__next').classList.toggle('disabled', state.page >= state.totalPage);
		html.get('.s-univel__pagination .s-univel__prev').classList.toggle('disabled', state.page <= 1);
	}

	function init() {
		update();
		controls.createListeners();
		const paginationElement = html.get('.s-univel__pagination');
		paginationElement.style.display = state.totalPage > 1 ? 'flex' : 'none';
	}

	init();
};


const data = Array.from(document.querySelectorAll('.s-univel__card'))
paginationStart(data)

//busca
const searchButton = document.getElementById('busca');
const clearField = document.querySelector('.s-search__buttonclean');
const list = document.querySelector('.s-univel__list');
const pagination = document.querySelector('.s-univel__pagination');
const resultContainer = document.querySelector('.s-univel__result');
let results = [];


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
		'n': '[n]'
		// Add more variations as needed
	};

	let pattern = query.split('').map(char => variations[char] || char).join('.*');
	return new RegExp(pattern, 'i');
};

const search = () => {
	clearField.classList.add('active');
	const query = searchButton.value.toLowerCase();
	pagination.style.display = 'none';
	list.style.display = 'none';
	resultContainer.style.display = 'grid';

	if (query === '') {
		resultContainer.style.display = 'none';
		pagination.style.display = 'flex';
		list.style.display = 'grid'
		results = [];
		updateResults();
		return;
	}

	const regex = createRegexPattern(query);

	results = data.filter(item => {
		const text = item.textContent.toLowerCase();
		if (regex.test(text)) {
			return true;
		} else {
			const distance = levenshteinDistance(query, text);
			return distance <= 3;
		}
	});

	updateResults();
};

const updateResults = () => {
	resultContainer.innerHTML = '';
	results.forEach(item => {
		const clone = item.cloneNode(true);
		clone.classList.add('active');
		resultContainer.appendChild(clone);
	});
};

document.getElementById('busca').addEventListener('input', search);

clearField.addEventListener('click', () => {
	searchButton.value = '';
	data.map(item => item.classList.remove('hide'))
	clearField.classList.remove('active');
	resultContainer.style.display = 'none';
	pagination.style.display = 'flex';
	list.style.display = 'grid';
})

//modalidade
const modalidade = document.querySelector('.s-search__modalidade');
const modalidadeDropdown = document.querySelector('.s-search__modalidade__dropdown');

modalidade.addEventListener('click', () => {
	modalidadeDropdown.classList.toggle('show');
	modalidade.classList.toggle('active');
})

modalidadeDropdown.querySelectorAll('span').forEach((item) => {
	item.addEventListener('click', () => {
		if (item.innerText.toLowerCase() !== 'ambos') {
			modalidade.querySelector('span').innerText = item.innerText
			paginationStart(filterByModality(item.innerText.toLowerCase()));
		} else {
			paginationStart(data)
		}
	});
})

const filterByModality = (text) => {
	return data.filter((item) => {
		const tags = item.querySelectorAll('.s-univel__card__tags span');
		return Array.from(tags).some((tag) => tag.innerText.toLowerCase() === text);
	});
};

