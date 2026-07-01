document.addEventListener('DOMContentLoaded', () => {
    const counters = document.querySelectorAll('.counter-from-zero');

    const startCounter = (counter) => {
        const total = parseInt(counter.getAttribute('data-total'), 10);
        if (isNaN(total)) return;

        const duration = 2000; // 2 seconds
        const startTime = performance.now();
        const formatter = new Intl.NumberFormat();

        const animate = (currentTime) => {
            const elapsedTime = currentTime - startTime;
            const progress = Math.min(elapsedTime / duration, 1);
            const currentCount = Math.floor(progress * total);

            counter.textContent = formatter.format(currentCount);

            if (progress < 1) {
                requestAnimationFrame(animate);
            }
        };

        requestAnimationFrame(animate);
    };

    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                startCounter(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });

    counters.forEach(counter => {
        observer.observe(counter);
    });
});
