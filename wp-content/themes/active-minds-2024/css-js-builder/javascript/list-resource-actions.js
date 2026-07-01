const sliderEl = document.querySelector(
	'.list-resource-actions #resource-action-toggle'
);

if (sliderEl) {
	const container = sliderEl.closest('.list-resource-actions');
	const loadMoreBtn = container.querySelector('#load-more-resource-actions');
	const loadMoreWrapper = container.querySelector('.load-more-wrapper');
	let currentPageSize = 6;

	const updateCards = (value) => {
		const durations = ['mins', 'hours', 'days', 'weeks'];
		const currentDuration = durations[value];

		const allCards = Array.from(container.querySelectorAll('.resource-action-card'));
		const matchingCards = allCards.filter((card) =>
			card.classList.contains(`resource-action-card--${currentDuration}`)
		);

		// Hide everything first
		allCards.forEach((card) => card.classList.add('hidden'));

		// Show only the first currentPageSize matching cards
		matchingCards.forEach((card, index) => {
			if (index < currentPageSize) {
				card.classList.remove('hidden');
			}
		});

		// Toggle "Load More" button visibility
		if (loadMoreWrapper) {
			if (matchingCards.length > currentPageSize) {
				loadMoreWrapper.classList.remove('hidden');
			} else {
				loadMoreWrapper.classList.add('hidden');
			}
		}
	};

	const updateSliderBackground = (value) => {
		const progress = (value / sliderEl.max) * 100;
		sliderEl.style.background = `linear-gradient(to right, #487ABD ${progress}%, rgba(51, 51, 51, 0.5) ${progress}%)`;
	};

	sliderEl.addEventListener('input', (event) => {
		const newVal = event.target.value;
		currentPageSize = 6; // Reset pagination on filter change
		updateSliderBackground(newVal);
		updateCards(newVal);
	});

	if (loadMoreBtn) {
		loadMoreBtn.addEventListener('click', () => {
			currentPageSize += 6;
			updateCards(sliderEl.value);
		});
	}

	// Initial call
	updateSliderBackground(sliderEl.value);
	updateCards(sliderEl.value);
} else {
	console.warn('Cannot connect to resources slider: No slider found');
}
