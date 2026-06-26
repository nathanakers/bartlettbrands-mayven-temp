<header id="header">
    <div class="container">
        <div class="logo">
            <a href="/">
                <div class="logo-img">
                    @if(!empty(option('header.logo')))
                        {{ Helper::image(option('header.logo'), 'large', ['width' => option('header.logo_width')]) }}
                    @endif
                </div>
                <div class="logo-txt">
                    @if(!empty(option('header.logo_text')))
                        {{ Helper::image(option('header.logo_text'), 'large', ['width' => option('header.logo_text_width')]) }}
                    @endif
                </div>
            </a>
        </div>
        <a href="#" class="nav-opener">
            <div class="lines">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </a>
        <div class="nav-wrap">
            <nav id="nav">
                <?php wp_nav_menu([
                    'theme_location'  => 'main_left_nav',
                    'menu'            => 'main_left_nav',
                    'echo'            => true,
                    'fallback_cb'     => '',
                    'container'       => false,
                    'items_wrap'      => '<ul id="%1$s" class="%2$s">%3$s</ul>'
                ]); ?>
                <?php wp_nav_menu([
                    'theme_location'  => 'main_right_nav',
                    'menu'            => 'main_right_nav',
                    'echo'            => true,
                    'fallback_cb'     => '',
                    'container'       => false,
                    'items_wrap'      => '<ul id="%1$s" class="%2$s">%3$s</ul>'
                ]); ?>
            </nav>
        </div>
    </div>
</header>
