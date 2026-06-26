import 'slick-carousel';

export const HeroAnimation = () => {
	let previousWidth = $(window).width();
	let initWidth = 1058;

	if (window.innerWidth > 3000) {
		initWidth = 1440;
	}

	const resizeElements = (scrollPosition) => {
		const maxViewportWidth = $(window).width();
		const initWidthPercentage = (initWidth / maxViewportWidth) * 100;

		const newWidth = Math.min(100, initWidthPercentage + scrollPosition / 4);
		const newHeight = Math.min(100, 60 + scrollPosition / 5);

		$('.hero-slider, .slide').each(function() {
			$(this).css('width', `${newWidth}vw`);
			$(this).css('height', `${newHeight}vh`);

			$(this).find('img').each(function() {
				$(this).css('width', `${newWidth}vw`);
				$(this).css('height', `${newHeight}vh`);

				const maxRadius = 15;
				const newRadius = Math.max(0, maxRadius - scrollPosition / 15);
				$(this).css('border-radius', `${newRadius}px`);
			});
		});

		$('.slider').slick('setPosition');
	};

	$(document).on('scroll', () => {
		if ($(window).width() <= 1024) {
			return;
		}

		const scrollPosition = $(window).scrollTop();
		resizeElements(scrollPosition);
	});

	$(window).on('resize', () => {
		if ($(window).width() <= 1024 && previousWidth >= 1024) {
			location.reload();
		} else if ($(window).width() > 1024 && previousWidth <= 1024) {
			location.reload();
		}

		const currentWidth = $(window).width();

		if (currentWidth !== previousWidth && currentWidth > 1024) {
			const scrollPosition = $(window).scrollTop();
			resizeElements(scrollPosition);

			previousWidth = currentWidth;
		}
	});
};
