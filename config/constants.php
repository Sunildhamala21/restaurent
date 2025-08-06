<?php

return [
	'default_image_url' => env('WEB_URL') . '/img/default-sm.gif',
	'default_large_image_url' => env('WEB_URL') . '/img/default.gif',
	'default_hero_banner' => env('WEB_URL') . '/img/hero.jpg',
	'default_user' => env('WEB_URL') . '/img/user.png',
    'recaptcha' => [
        'sitekey' => env('RECAPTCHA_SITE_KEY'),
        'secret' => env('RECAPTCHA_SECRET_KEY'),
    ],
];
