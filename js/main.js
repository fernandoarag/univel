"use strict";

function scrollToTop() {
	window.scrollTo({
		top: 0,
		behavior: "smooth",
	});
}
document
	.getElementById("scrollToTopBtn")
	.addEventListener("click", scrollToTop);

//add arrows on buttons
const injectSvg = (side) => {
	if (side === "left") {
		return `
			<svg
				xmlns="http://www.w3.org/2000/svg"
				width="24"
				height="24"
				viewBox="0 0 24 24"
				fill="none"
				class="arrow"
			>
				<path
					d="M14 17L10 12L14 7"
					stroke="currentColor"
					stroke-width="1.5"
					stroke-linecap="round"
					stroke-linejoin="round"
				/>
			</svg>`;
	} else if (side == "right") {
		return `<svg
				xmlns="http://www.w3.org/2000/svg"
				width="24"
				height="24"
				viewBox="0 0 24 24"
				fill="none"
				class="arrow"
			>
				<path
					d="M10 7L14 12L10 17"
					stroke="currentColor"
					stroke-width="1.5"
					stroke-linecap="round"
					stroke-linejoin="round"
				/>
			</svg>`;
	} else if (side == "submenu") {
		return `
			<svg
				xmlns="http://www.w3.org/2000/svg"
				width="20"
				height="20"
				viewBox="0 0 20 20"
				fill="none"
			>
				<path
					d="M5.8335 8.33333L10.0002 11.6667L14.1668 8.33333"
					stroke="#00A4DB"
					stroke-width="1.5"
					stroke-linecap="round"
					stroke-linejoin="round"
				/>
			</svg>`;
	} else if (side == "dropdown") {
		return `<svg
				xmlns="http://www.w3.org/2000/svg"
				width="20"
				height="20"
				viewBox="0 0 20 20"
				fill="none"
			>
				<path
					d="M5.8335 8.33333L10.0002 11.6667L14.1668 8.33333"
					stroke="#00A4DB"
					stroke-width="1.5"
					stroke-linecap="round"
					stroke-linejoin="round"
				/>
			</svg>`;
	}
};

const getAllArrow = document.querySelectorAll("[data-arrow]");
const getAllLinksSub = document.querySelectorAll("[data-menu]");

if (getAllArrow || getAllLinksSub) {
	const addArrows = () => {
		getAllArrow.forEach((element) => {
			const currentText = element.textContent;

			element.innerHTML =
				element.dataset.arrow === "right"
					? currentText + injectSvg(element.dataset.arrow)
					: injectSvg(element.dataset.arrow) + currentText;
		});

		getAllLinksSub.forEach((link) => {
			const currentText = link.textContent;
			link.innerHTML = currentText + injectSvg(link.dataset.menu);
		});
	};

	addArrows();
}

const handleChangeTab = (firstNodeElement, secondNodeElement) => {
	const arr1 = document.querySelectorAll(`.${firstNodeElement}`);
	const arr2 = document.querySelectorAll(`.${secondNodeElement}`);

	arr1[0].classList.add(`${firstNodeElement}--active`);
	arr2[0].classList.add(`${secondNodeElement}--active`);

	arr1.forEach((node, index) => {
		node.addEventListener("click", () => {
			arr1.forEach((n) =>
				n.classList.remove(`${firstNodeElement}--active`)
			);
			arr2.forEach((n) =>
				n.classList.remove(`${secondNodeElement}--active`)
			);
			arr1[index].classList.add(`${firstNodeElement}--active`);
			arr2[index].classList.add(`${secondNodeElement}--active`);
		});
	});
};

//Header - Main
const allLinks = document.querySelectorAll('[data-menu="dropdown"]');
const allSubmenus = document.querySelectorAll("#menu-content");
const allLinksMobile = document.querySelectorAll("#menu-link-mobile");
const allSubmenusMobile = document.querySelectorAll("#menu-content-mobile");
const AllBtnsPrevSubmain = document.querySelectorAll("#btn-prev-submain");

//Desktop
allLinks.forEach((link, index) => {
	link.addEventListener("click", (event) => {
		event.preventDefault();

		const submenu = allSubmenus[index];

		const isActive = submenu.classList.contains("active");

		allSubmenus.forEach((submenu) => {
			submenu.classList.remove("active");
		});

		allLinks.forEach((menuLink) => {
			menuLink.classList.remove("active");
		});

		if (!isActive) {
			const linkPosition = link.getBoundingClientRect();
			const viewportHeight = window.innerHeight;
			const top = Math.min(
				viewportHeight - submenu.offsetHeight,
				linkPosition.bottom + 20
			);
			const left =
				linkPosition.left +
				(link.offsetWidth - submenu.offsetWidth) / 2;

			submenu.style.top = `${top}px`;
			submenu.style.left = `${left}px`;

			submenu.classList.add("active");
			link.classList.add("active");
		}
	});
});

//Mobile
allLinksMobile.forEach((link, index) => {
	link.addEventListener("click", (event) => {
		event.preventDefault();

		const submenu = allSubmenusMobile[index];

		const isActive = submenu.classList.contains("active");

		allSubmenusMobile.forEach((submenu) => {
			submenu.classList.remove("active");
		});

		allLinksMobile.forEach((menuLink) => {
			menuLink.classList.remove("active");
		});

		if (!isActive) {
			submenu.classList.add("active");
			link.classList.add("active");
		}
	});
});



AllBtnsPrevSubmain.forEach((btnPrevSubmain) => {
	btnPrevSubmain.addEventListener("click", () => {
		allSubmenusMobile.forEach((submenu) => {
			submenu.classList.remove("active");
		});
		allLinksMobile.forEach((menuLink) => {
			menuLink.classList.remove("active");
		});
	});
});

//Header - Submenu
const getAllSubmenus = document.querySelectorAll('.header__main__submenu');
const getAllSubmenuLink = document.querySelectorAll('.header__main__nav__menu__link');
if (getAllSubmenus.length > 0) {
	getAllSubmenus.forEach((submenu, index) => {
		submenu.addEventListener('mouseleave', () => {
			submenu.classList.remove("active");
			getAllSubmenuLink[index].classList.remove("active");
		});
	});
}


//Header - Mobile
const btnMenuMobile = document.querySelector(".header__mobile__menu");
const navMenuMobile = document.querySelector(".header__mobile__nav");
const allIconMenuMobile = document.querySelectorAll(".header__mobile__icon");

if (btnMenuMobile) {
	btnMenuMobile.addEventListener("click", () => {
		navMenuMobile.classList.toggle("active");
		allIconMenuMobile.forEach((icon) => {
			icon.classList.toggle("active");
		});
	});
}

//Headers - Scrolling
const header = document.querySelector(".header__main");

const handleScrolling = () => {
	let offSet = 0;
	const scrollCheck = () => {
		if (header) {
			if (offSet > window.scrollY || window.scrollY === 0) {
				header.classList.remove("hide");
				header.classList.add("scrolling");
			} else {
				header.classList.add("hide");
				header.classList.remove("scrolling");
			}
			offSet === 0
				? header.classList.remove("scrolling")
				: header.classList.add("scrolling");
		}
	};

	scrollCheck();

	window.addEventListener("scroll", scrollCheck);

	return () => window.removeEventListener("scroll", scrollCheck);
};

handleScrolling();

//Header - Blog
const allLinksBlog = document.querySelectorAll('.header-blog__nav .submenu');
const allSubmenusBlog = document.querySelectorAll(".header-blog__nav .sub-menu");

if (allLinksBlog.length) {
	allSubmenusBlog.forEach((submenu, index) => {
		submenu.addEventListener('mouseleave', () => {
			submenu.classList.remove("active");
			allLinksBlog[index].classList.remove("active");
		});

		const items = submenu.querySelectorAll('li');
		if (items.length > 7) {
			submenu.classList.add("grid");
			submenu.style.gridTemplateColumns = `repeat(${Math.ceil(items.length / 7)}, auto)`;
		}
	});

	allLinksBlog.forEach((link, index) => {
		link.addEventListener("click", () => {

			const isActive =
				allSubmenusBlog[index].classList.contains("active");

			allSubmenusBlog.forEach((submenu) => {
				submenu.classList.remove("active");
			});

			allLinksBlog.forEach((menuLink) => {
				menuLink.classList.remove("active");
			});

			if (!isActive) {
				allSubmenusBlog[index].classList.add("active");
				link.classList.add("active");
			}
		});
	});
}
