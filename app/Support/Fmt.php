<?php

namespace App\Support;

use Illuminate\Support\HtmlString;

class Fmt
{
    /** Escape text, turning [[word]] into a gradient highlight. */
    public static function highlight(?string $text): HtmlString
    {
        return new HtmlString(preg_replace('/\[\[(.+?)\]\]/', '<span class="grad">$1</span>', e((string) $text)));
    }
}
