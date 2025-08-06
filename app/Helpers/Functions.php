
<?php

use Illuminate\Support\Str;

if (!function_exists('breadCrumbTitle')) {
    function breadCrumbTitle($segment) {
        // Customize this logic as per your requirement
        return ucwords(str_replace('-', ' ', $segment));
    }
}