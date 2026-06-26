<footer id="footer">
    <div class="footer-t">
        <div class="container">
            <div class="signup-col">
                <div class="inner">
                    @if(option('footer.sign_up_title'))
                    <p class="sign-up-title">{{ option('footer.sign_up_title') }}</p>
                    @endif
                    <div id="mc_embed_signup" class="signup-form">
                        <form action="https://bartlettbrands.us7.list-manage.com/subscribe/post?u=ea8809791249ba98e2379bcb8&amp;id=60dbd1ac33&amp;f_id=0042b3e4f0" method="post" id="mc-embedded-subscribe-form" name="mc-embedded-subscribe-form" class="validate" target="_blank">
                            <input type="email" value="" name="EMAIL" class="email" id="mce-EMAIL" placeholder="Enter Your Email" required>
                            <!-- real people should not fill this in and expect good things - do not remove this or risk form bot signups-->
                            <div aria-hidden="true" style="position: absolute; left: -5000px;">
                                <input type="text" name="b_ea8809791249ba98e2379bcb8_60dbd1ac33" tabindex="-1" value="">
                            </div>

                            <input type="submit" value="Subscribe" name="subscribe" id="mc-embedded-subscribe" class="button">
                        </form>
                        <div id="mce-responses" class="clear">
                            <div class="response" id="mce-error-response" style="display: none;"></div>
                        </div>
                        <div class="success-message">
                            Thank you!
                        </div>
                    </div>
                </div>
            </div>
            <div class="footer-separator"></div>
            <div class="social-col">
                <div class="inner">
                    <?php $social = option('footer.social'); ?>
                    @if(!empty($social['links']))
                    <ul class="social-links">
                        @foreach($social['links'] as $link)
                        @if(!empty($link['link']['title']))
                        <li><a href="{{ $link['link']['url'] }}" target="{{ $link['link']['target'] }}">{{ $link['link']['title'] }}</a></li>
                        @endif
                        @endforeach
                    </ul>
                    @endif
                </div>
                <?php $contact = option('footer.contact'); ?>
                @if(!empty($social['links']))
                <span class="mail"><a id="contact-email" href="mailto:{{ $contact['mail'] }}">{{ str_replace('@', '@', $contact['mail']) }}</a></span>
                @endif
            </div>
        </div>
    </div>
    @if(option('footer.copyright'))
    <div class="row">
        <span class="copyright">{{ option('footer.copyright') }}</span>
    </div>
    @endif
</footer>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script type="text/javascript" src="//s3.amazonaws.com/downloads.mailchimp.com/js/mc-validate.js"></script>
<script type="text/javascript">
    (function($) {
        window.fnames = new Array();
        window.ftypes = new Array();
        fnames[0] = 'EMAIL';
        ftypes[0] = 'email';

        $('#mc-embedded-subscribe-form').submit(function(event) {
            event.preventDefault();
            var email = $('#mce-EMAIL').val();

            try {
                $.ajax({
                    type: 'POST',
                    url: 'https://bartlettbrands.us7.list-manage.com/subscribe/post?u=ea8809791249ba98e2379bcb8&id=60dbd1ac33&f_id=0042b3e4f0&c=?',
                    data: $('#mc-embedded-subscribe-form').serialize(),
                    cache: false,
                    dataType: 'json',
                    contentType: 'application/json; charset=utf-8',
                    success: function(data) {
                        if (data.result === 'error') {
                            $('#mce-error-response').html('The email address you entered is invalid or already in use. Please try a different one.').show();
                        } else if (data.result === 'success') {
                            $('.success-message').show();
                            $('#mce-error-response').hide();
                        }
                    },
                    error: function(err) {
                        $('#mce-error-response').html('The email address you entered is invalid or already in use. Please try a different one.').show();
                    }
                });
            } catch (error) {
                $('#mce-error-response').html("An unexpected error occurred. Please try again.").show();
            }
        });

    }(jQuery));

    var $mcj = jQuery.noConflict(true);
</script>