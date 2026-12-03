<?php
// Golden Fern: Indian English for browsers, Facebook/WhatsApp previews and AI tools.
add_filter('language_attributes', function ($o) { return str_replace('lang="en-US"', 'lang="en-IN"', $o); });
add_filter('wpseo_locale', function () { return 'en_IN'; });
add_filter('wpseo_og_locale', function () { return 'en_IN'; });
