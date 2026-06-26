import './in-viewport.js'

class Animations {
    constructor() {
        this.latestKnownScrollY = 0;
        this.ticking = false;
        this.cache = {
            $html: $('html'),
            $doc: $(document),
            $body: $(document.body),
            $window: $(window),
            $header: $('#header'),
            $footer: $('#footer'),
        };
        this.init();
    }
    requestTick() {
        if (!this.ticking) {
            requestAnimationFrame(this.update.bind(this));
        }
        this.ticking = true;
    }
    recalc() {
        this.cache.mediaWidth = window.innerWidth;
        this.cache.clientWidth = this.cache.$window.width();
        this.cache.clientHeight = this.cache.$window.height();
        this.cache.documentHeight = this.cache.$doc.height();
    }

    init() {
        this.initHeroAnimation();
        this.initAppearAnimation();
        this.recalc();

        this.cache.$window.on('scroll', () => {
            this.onScroll();
        }).scroll();

        this.cache.$window.on('resize', () => {
            this.onResize();
        });
    }

    initHeroAnimation() {
        this.appearingIntro = $('[data-appear-hero]');
        if (typeof this.appearingIntro !== 'undefined' && this.appearingIntro.length) {
            this.appearingIntroItems = this.appearingIntro.find('[data-appear-hero-item]');
            if(this.appearingIntroItems.length) {
                this.appearingIntroItems.each(function (index) {
                    const delayDefault = 0.1;
                    let el = $(this),
                        delay = (parseFloat(el.data('animationDelay')) >= 0) ? parseFloat(el.data('animationDelay')) : delayDefault;
                    el
                        .attr('data-transition-delay', (index * delay) + 's')
                        .css({
                            '-webkit-transition-delay': (index * delay) + 's',
                            'transition-delay': (index * delay) + 's'
                        });
                });
            }
            const introTimeout = this.appearingIntroItems.length || 3;
            this.preventAppearingAnimation = true;
            this.appearingIntro.addClass('is-appeared');

            setTimeout(() => {
                this.preventAppearingAnimation = false;
                this.cache.$window.scroll();
            }, introTimeout * 100);
        }
    }

    initAppearAnimation() {
        this.appearingBlocks = $('[data-appear-block]');
        this.appearingGroups = $('[data-appear-group]');
        this.appearingCommons = $('[data-appear-text], [data-appear-text-group], [data-appear-fade-in]');

        const delayDefault = 0.15;

        if (this.appearingBlocks.length) {
            this.appearingBlocks.each(function () {
                let el = $(this),
                    delay = (parseFloat(el.data('animationDelay')) >= 0) ? parseFloat(el.data('animationDelay')) : delayDefault;
                el.find('> *').each(function (index) {
                    let item = $(this);
                    if (index > 0) {
                        item
                            .attr('data-transition-delay', (index * delay) + 's')
                            .css({
                                '-webkit-transition-delay': (index * delay) + 's',
                                'transition-delay': (index * delay) + 's'
                            });
                    }
                });
            });
        }

        if (this.appearingGroups.length) {
            this.appearingGroups.each(function () {
                let el = $(this),
                    initDelay = (parseFloat(el.data('animationInitDelay')) >= 0) ? parseFloat(el.data('animationInitDelay')) : 0,
                    delay = (parseFloat(el.data('animationDelay')) >= 0) ? parseFloat(el.data('animationDelay')) : delayDefault;
                el.find('[data-appear-group-item]').each(function (index) {
                    let item = $(this),
                        itemIndex = (parseInt(item.data('itemIndex')) >= 0) ? parseInt(item.data('itemIndex')) : index,
                        delayVal = ((itemIndex * delay) + initDelay) + 's';
                    item
                        .attr('data-transition-delay', delayVal)
                        .css({
                            'transition-delay': delayVal
                        });
                });
            });
        }

    }
    onScroll() {
        this.latestKnownScrollY = this.cache.$window.scrollTop();
        this.requestTick();
    }
    onResize() {
        this.recalc();
    }
    update() {
        const self = this;
        this.ticking = false;
        let scrollTop = this.latestKnownScrollY;
        let scrollBottom = this.latestKnownScrollY + this.cache.clientHeight;
        const offsetDefault = 0.01;

        if(! this.preventAppearingAnimation ) {
            if (typeof this.appearingBlocks !== 'undefined' && this.appearingBlocks.length) {
                this.appearingBlocks.not('.is-appeared').each(function (index, item) {
                    let el = $(item),
                        appearOffset = (typeof el.data('appearOffset') !== 'undefined') ? el.data('appearOffset') : offsetDefault;

                    if (el.isInViewportWithOffset(scrollTop, scrollBottom, appearOffset, self.cache.clientHeight)) {
                        el.addClass('is-appeared');
                    }
                });
            }

            if (typeof this.appearingGroups !== 'undefined' && this.appearingGroups.length) {
                this.appearingGroups.not('.is-appeared').each(function (index, item) {
                    let el = $(item),
                        appearOffset = (typeof el.data('appearOffset') !== 'undefined') ? el.data('appearOffset') : offsetDefault;

                    if (el.isInViewportWithOffset(scrollTop, scrollBottom, appearOffset, self.cache.clientHeight)) {
                        el.addClass('is-appeared');
                    }
                });
            }


            if (typeof this.appearingCommons !== 'undefined' && this.appearingCommons.length) {
                this.appearingCommons.not('.is-appeared').each(function (index, item) {
                    let el = $(item),
                        appearOffset = (typeof el.data('appearOffset') !== 'undefined') ? el.data('appearOffset') : offsetDefault;
                    if (el.isInViewportWithOffset(scrollTop, scrollBottom, appearOffset, self.cache.clientHeight)) {
                        el.addClass('is-appeared');
                    }
                });
            }
        }
    }

}

export default Animations