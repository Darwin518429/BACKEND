<!-- [BACKEND] reCAPTCHA a partir de 3 intents fallits -->
<?php if (!empty($calCaptcha)): ?>
<div class="g-recaptcha" data-sitekey="<?php echo RECAPTCHA_SITE_KEY ?>"></div>
<?php endif; ?>