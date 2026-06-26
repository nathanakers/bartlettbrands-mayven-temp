(function($) {

$.fn.isInViewportWithOffset = function (scrollTop, scrollBottom, _offset, clientHeight, log) {
    var el = jQuery(this);
    var elementTop = el.offset().top;
    var elementBottom = elementTop + el.outerHeight();
    var offset = clientHeight * _offset;
    var viewportTop = scrollTop + offset;
    var viewportBottom = scrollBottom - offset;
    if (log) {
        console.clear();
        console.log('elementTop', elementTop, 'viewportTop', viewportTop);
        console.log('elementBottom', elementBottom, 'viewportBottom', viewportBottom);
        console.log('offset', offset);
        if (elementBottom < viewportBottom && elementTop > viewportTop) {
            console.log('Appeared');
        }
    }
    // return viewportBottom > elementTop && viewportTop < elementBottom;
    return viewportBottom > elementTop;
};

}(jQuery));
