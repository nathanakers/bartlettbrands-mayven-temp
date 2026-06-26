import '../global.js'
import objectFitImages from 'object-fit-images';
import 'jquery-validation';
import './Animations';
import Animations from "./Animations";
import 'slick-carousel';

export const FormValidation = () => {
    $('.box form.foot').each(function(){
        $(this).validate({
            errorPlacement: function() {
                return;
            },
            highlight: function(element) {
                $(element).addClass('error');
            },
            unhighlight: function(element) {
                $(element).removeClass('error');
            },
            submitHandler: function(form) {
                let $form = $(form);
                let nonce = $('#download-form-nonce').val();
                let resourceId = $form.data('resource-id');

                $.ajax({
                    type: $form.attr('method'),
                    url: $form.attr('action'),
                    data: $form.serialize(),
                    cache: false,
                    dataType: "jsonp",
                    jsonp: "c",
                    contentType: "application/json; charset=utf-8",
                    error       : function(err) {

                    },
                    success     : function(data) {
                        $.post('/wp-admin/admin-ajax.php', {action: 'download-resource',async: "false", 'download-form-nonce': nonce, 'resourceId':  resourceId }, data => {
                            if(data.url.length) {
                                var a = document.createElement('a');
                                a.href = data.url;
                                a.setAttribute('download', data.fileName);
                                document.body.append(a);
                                a.click();
                                a.remove();
                            }
                            $form[0].reset();
                            $form.find('input').removeClass('error');
                            $form.parents('.box').find('.success-message-lead-form').fadeIn();
                        });
                    }
                });
            }
        });
    });

    $('.signup-form form').validate({
        errorPlacement: function() {
            return;
        },
        highlight: function(element) {
            $(element).addClass('error');
        },
        unhighlight: function(element) {
            $(element).removeClass('error');
        },
        submitHandler: function(form) {
            var $form = $(form);

            $.ajax({
                type: $form.attr('method'),
                url: $form.attr('action'),
                data: $form.serialize(),
                cache: false,
                dataType: "jsonp",
                jsonp: "c",
                contentType: "application/json; charset=utf-8",
                error       : function(err) {

                },
                success     : function(data) {
                    if (data.result != "success") {
                        $('.signup-form .error-message').html(data.msg).show();
                    } else {
                        $('.signup-form .error-message').hide();
                        $form.hide();
                        $('.signup-form .success-message').show();
                    }
                }
            });
        }
    });
}

export const MobileNav = () => {
    var navopener = $('.nav-opener'),
    navwrap   = $('.nav'),
    links     = navwrap.find('a'),
    navactive = 'nav-active';

    navopener.click(function() {
        $('body').toggleClass(navactive);
    });

    $('.nav li').each(function() {
        var item = $(this);
        var drop = item.find('ul');
        var link = item.find('a').eq(0);
        if(drop.length) {
            item.addClass('hasdrop');
            if(link.length) link.addClass('hasdrop-a').attr({'data-more': '', 'data-outside': ''});
        }
    });

    links.click(function() {
        $(this).hasClass('hasdrop-a') ? false : $('body').removeClass(navactive);
    });

    // $('html').on('click touchstart pointerdown MSPointerDown', function(e) {
    //     var target = $(e.target);
    //     if(!target.closest(navopener).length && !target.closest(navwrap).length) {
    //         $('body').removeClass(navactive);
    //     }
    // });
}

export const Modal = () => {
    if($('.studio .modal.show').length) {
        $('body').addClass('modal-active');
    }

    var location = '/' + $('[data-page]').data('page') + '/';

    $('[data-modal]').on('click', function() {
        $('body').addClass('modal-active');
        $('.modal').removeClass('show');
        $($(this).attr('href')).addClass('show');
        if($(this).data('slug').length) {
            history.replaceState({}, '', location + $(this).data('slug'));
        }
        return false;
    });

    function removeClass() {
        if($('body').hasClass('modal-active')){
            history.replaceState({}, '', location);
        }
        $('body').removeClass('modal-active');
        $('.modal').removeClass('show');
    }

    $('.modal .close').click(function(e) {
        e.preventDefault();
        removeClass();
    });

    $('html').on('click touchstart pointerdown MSPointerDown', function(e) {
        var target = $(e.target);
        if(!target.closest('.modal-box').length) {
            removeClass();
        }

        if( !target.closest('.success-message-lead-form').length && $('.success-message-lead-form').is(":visible")) {
            $('.success-message-lead-form').fadeOut();
        }
    });

    $(document).keyup((e) => {
        (e.keyCode === 27) ? removeClass() : null;

        var id = $('.modal.show');
        if (e.keyCode === 39) {
            if(id.next().hasClass('modal')) {
                $(id).removeClass('show');
                $(id).next('.modal').addClass('show');
                if($(id).next('.modal').data('slug').length) {
                    history.pushState({}, '', location + $(id).next('.modal').data('slug'));
                }
            }
        }
        if (e.keyCode === 37) {
            if(id.prev().hasClass('modal')) {
                $(id).removeClass('show');
                $(id).prev('.modal').addClass('show');
                if($(id).prev('.modal').data('slug').length) {
                    history.pushState({}, '', location + $(id).prev('.modal').data('slug'));
                }
            }
        }
    });
}

export const Anchor = () => {
    $('.scroll-to, .menu-scroll-to > a').click(function () {
        if (location.pathname.replace(/^\//, '') == this.pathname.replace(/^\//, '') && location.hostname == this.hostname) {
            var target = $(this.hash);
            target = target.length ? target : $('[name=' + this.hash.slice(1) + ']');
            if (target.length) {
                $('html, body').animate({
                    scrollTop: target.offset().top
                }, 1000);

                return false;
            }
        }
    });
}

export const ObjectFit = () => {
    var $someImages = $('img');
    objectFitImages($someImages, {watchMQ: true});
}

export const CopyLink = () => {
    const copyEmailLink = document.getElementById('contact-email');
    // Copy email to clipboard
    copyEmailLink.onclick = e => {
        e.preventDefault();
        const email = e.target.href.replace('mailto:', '');
        copyToClipboard(email);
        e.target.classList.add('is-copied');
        setTimeout(() => { e.target.classList.remove('is-copied') }, 1000);
    }

    // Copy-paste straight from the internets
    const copyToClipboard = str => {
        const el = document.createElement('textarea');
        el.value = str;
        el.setAttribute('readonly', '');
        el.style.position = 'absolute';
        el.style.left = '-9999px';
        document.body.appendChild(el) ;
        const selected =
            document.getSelection().rangeCount > 0
                ? document.getSelection().getRangeAt(0)
                : false;
        el.select();
        document.execCommand('copy');
        document.body.removeChild(el);
        if (selected) {
            document.getSelection().removeAllRanges();
            document.getSelection().addRange(selected);
        }
    }
}

export const initAnimations = () => {
    new Animations();
}

export const initFixedHeader = () => {
    var lastScroll = jQuery(window).scrollTop();
    jQuery(window).on('scroll', function (e) {
        if (jQuery('body').hasClass('navmain-active') && window.innerWidth < 1024) return;
        
        var win = jQuery(window),
        currentScroll = win.scrollTop(),
        wrapper = jQuery('#wrapper');
        
        if (currentScroll > lastScroll && currentScroll > 0) {
            // Scrolling down
            wrapper.addClass('header-sticky');
            wrapper.removeClass('header-visible');
        } else {
            // Scrolling up
            if (currentScroll <= 0) {
                wrapper.removeClass('header-sticky header-visible');
            } else {
                wrapper.addClass('header-sticky header-visible');
            }
        }

        lastScroll = currentScroll;
    });
    jQuery(window).scroll();
}

export const initSlickSlider = () => {
    $('.slider').slick({
        autoplay: true,
        autoplaySpeed: 500,
        fade: true,
    });
}

export const FormOpener = () => {
    let footerForm = $('.signup-col .signup-form input[type="email"]');

    footerForm.focus(function(){
        $(this).addClass('open');
    });

    footerForm.focusout(function(){
        if(!$(this).val().length) {
            $(this).removeClass('open');
        }
    });
}
