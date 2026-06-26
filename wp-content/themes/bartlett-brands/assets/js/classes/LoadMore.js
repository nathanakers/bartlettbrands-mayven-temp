export const LoadMore = () => {
  $("#load-more-posts").on("click", (e) => {
    e.preventDefault();

	$(e.target).css('pointer-events', 'none');
	$(e.target).css('border-color', 'transparent');

	$(e.target)
		.html(`<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" display: block; shape-rendering: auto;" width="32px" height="32px" viewBox="0 0 24 24" preserveAspectRatio="xMidYMid">
        <circle cx="12" cy="12" fill="none" stroke="#000" stroke-width="2" r="8" stroke-dasharray="18.84955592153876 8.283185307179586">
        <animateTransform attributeName="transform" type="rotate" repeatCount="indefinite" dur="1s" values="0 12 12;360 12 12" keyTimes="0;1"/>
        </circle>
    </svg>`);


    let totalPosts = $('.news-list').attr('total-posts');
    let defaultImage = $('.news-list').attr('default-image');

    let displayed = $('.post-article').map(function() {
			return $(this).attr('data-id');
		}).get();

    let displayedCount = displayed.length;

    $.ajax({
		type: 'POST',
		dataType: 'json',
		url: wp_ajax.ajaxurl,
		data: {
			action: 'load_more_posts',
			displayed,
			defaultImage,
		},
		success: function(response) {
			$('.news-list').append(response.html);
			$('#load-more-posts').html(`Load More`);
			$('#load-more-posts').css('pointer-events', 'auto');
			$('#load-more-posts').css('border-color', '#000');
			if (displayedCount + 9 >= totalPosts) {
				$('#load-more-posts').hide();
			}
		},
		error: function() {
			console.log('error');
		},
	});
  });
};