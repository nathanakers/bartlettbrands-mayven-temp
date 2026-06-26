import './global.js'

import * as Helper from './classes/Helpers'
import * as LoadMore from './classes/LoadMore';
import * as HeroAnimation from './classes/HomepageHeroAnimation';
import AccordionClass from './classes/Accordion'

$(document).ready(function($){
    Helper.MobileNav();
    Helper.Modal();
    Helper.Anchor();
    Helper.ObjectFit();
    Helper.CopyLink();
    Helper.FormValidation();
    new AccordionClass();
    Helper.initAnimations();
    Helper.initFixedHeader();
    Helper.initSlickSlider();
    Helper.FormOpener();
    if ($('body').hasClass('home')) {
        HeroAnimation.HeroAnimation();
    }
    LoadMore.LoadMore();
});
