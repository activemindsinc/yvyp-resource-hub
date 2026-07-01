import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';

Alpine.plugin(collapse);

window.Alpine = Alpine;
Alpine.start();

document.addEventListener('DOMContentLoaded', function () {
	const toc = document.getElementById('ToC');
	const content = document.getElementById('pb-content');
	if (!toc || !content) return;

	const minimizeSidebarIfMobile = () => {
		if (window.innerWidth < 1024) {
			const sidebar = document.getElementById('sticky-sidebar');
			if (sidebar && window.Alpine) {
				window.Alpine.$data(sidebar).expanded = false;
			}
		}
	};

	const updateStickySidebarPosition = () => {
		const sidebar = document.getElementById('sticky-sidebar');
		if (!sidebar) return;

		const wpAdminBar = document.getElementById('wpadminbar');
		if (wpAdminBar && window.innerWidth >= 1024) {
			sidebar.classList.add('top-[32px]');
		}
	};

	// Find all headings (h2 and h3) within #pb-content
	const headings = content.querySelectorAll('h2:not(.not-toc), h3');
	const tocItems = [];
	const allHeadings = Array.from(headings).filter(
		(heading) => !heading.closest('.ignore-in-content-outline')
	);

	allHeadings.forEach((heading, index) => {
		// Ensure the heading has an ID
		if (!heading.id) {
			heading.id = 'section-' + index;
		}

		const li = document.createElement('li');
		const isH3 = heading.tagName.toLowerCase() === 'h3';
		const baseClasses = ' mb-[12px] ';

		li.className = isH3 ? 'ml-[20px] ' + baseClasses : baseClasses;
		// if it's the "Take Action" heading, hide it. But we still want it to show up as an element in the list itself
		// so the scrollspy removes the active style the penultimate item after scrolling past it
		if (heading.id === 'take-action') {
			li.className = 'hidden';
		}

		const a = document.createElement('a');
		a.href = '#' + heading.id;
		a.textContent = heading.textContent
			.trim()
			.split(' ')
			.map(word => word.charAt(0).toUpperCase() + word.slice(1).toLowerCase())
			.join(' ');
		a.className =
			'text-[18px]/[100%] text-gray-dark hover:text-blue-dark transition-colors underline';
		a.setAttribute('data-target', heading.id);

		// Smooth scroll on click
		a.addEventListener('click', (e) => {
			e.preventDefault();

			const target = document.getElementById(heading.id);
			if (target) {
				const headingScrollOffset =
					window.innerWidth <= 1023
						? 100
						: document.querySelector('#wpadminbar') ? 42 : 10; // extra 10px to account for scroll padding needs on scrollspy
				// console.log(
				// 	'headingScrollOffset: ',
				// 	headingScrollOffset,
				// 	'target.getBoundingClientRect().top',
				// 	target.getBoundingClientRect().top,
				// 	'window.pageYOffset',
				// 	window.pageYOffset,
				// );
				const top =
					target.getBoundingClientRect().top +
					window.pageYOffset -
					headingScrollOffset; // optional offset for sticky page header
				const behavior = window.innerWidth <= 1023 ? 'instant' : 'smooth';
				window.scrollTo({ top, behavior });
				// target.scrollIntoView({ behavior: 'smooth', block: 'start' });
				history.pushState(null, null, '#' + heading.id);

				minimizeSidebarIfMobile();
			}
		});

		li.appendChild(a);
		toc.appendChild(li);
		tocItems.push(a);
	});

	// Update Alpine hasToC state
	const visibleToCEntries = Array.from(toc.children).filter(
		(child) => !child.classList.contains('hidden')
	);
	if (window.Alpine) {
		const sidebar = document.getElementById('sticky-sidebar');
		if (sidebar) {
			const alpineData = window.Alpine.$data(sidebar);
			if (alpineData) {
				alpineData.hasToC = visibleToCEntries.length > 0;
				alpineData.hasAction = !!document.getElementById('sidebar--take-action-btn');
				alpineData.hasDownloads =
					document.querySelectorAll('.btn-sidebar-download').length > 0;
			}
		}
	}

	// IntersectionObserver for highlighting active item
	const observerOptions = {
		root: null,
		rootMargin: '-10% 0px -80% 0px',
		threshold: 0,
	};

	const observer = new IntersectionObserver((entries) => {
		entries.forEach((entry) => {
			if (entry.isIntersecting) {
				const id = entry.target.id;
				tocItems.forEach((item) => {
					if (item.getAttribute('data-target') === id) {
						item.classList.add('font-bold');
					} else {
						item.classList.remove('font-bold');
					}
				});
			}
		});
	}, observerOptions);

	allHeadings.forEach((heading) => observer.observe(heading));

	// Progress bar logic
	const progressBar = document.getElementById('progress-bar');
	const percentageText = document.getElementById('percentage');

	if (progressBar && percentageText && content) {
		const updateProgress = () => {
			const contentRect = content.getBoundingClientRect();
			const contentHeight = content.offsetHeight;

			// How much of the content has been scrolled past the top of the viewport
			// When contentRect.top is 0, we started reading the content.
			// When contentRect.bottom is viewportHeight, we finished reading the content.

			// Calculation:
			// Total scrollable distance for the content relative to viewport: contentHeight
			// Current scrolled distance: -contentRect.top
			// However, we want 0% when the top of content is at some offset, and 100% when the bottom is visible.

			// A simpler approach:
			// 0% at content top = 0 (or some offset)
			// 100% at content bottom = viewport height (or some offset)

			let percentage = 0;
			const startOffset = 100; // Offset for sticky header
			const currentPos = startOffset - contentRect.top;

			if (currentPos > 0) {
				percentage = Math.min(100, (currentPos / contentHeight) * 100);
			}

			const roundedPercentage = Math.round(percentage);
			progressBar.style.width = `${roundedPercentage}%`;
			percentageText.textContent = `${roundedPercentage}%`;
		};

		window.addEventListener('scroll', updateProgress);
		window.addEventListener('resize', () => {
			updateProgress();
			updateStickySidebarPosition();
		});
		updateProgress();
	}

	updateStickySidebarPosition();

	// Listen for a take action button click
	const takeActionBtn = document.getElementById('sidebar--take-action-btn');
	if (takeActionBtn) {
		takeActionBtn.addEventListener('click', function (e) {
			e.preventDefault();

			minimizeSidebarIfMobile();

			const target = document.getElementById('take-action');
			if (target) {
				const headingScrollOffset = window.innerWidth <= 1023 ? 88 : 0;
				const top =
					target.getBoundingClientRect().top +
					window.pageYOffset -
					headingScrollOffset;
				window.scrollTo({ top, behavior: 'smooth' });
			}
		});
	}
});
