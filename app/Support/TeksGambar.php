<?php

namespace App\Support;

use Illuminate\Support\HtmlString;

/** Escapes plain text, but lets <img src="images/..." alt="..."> through. */
class TeksGambar
{
    public static function render(?string $text): HtmlString
    {
        return new HtmlString(preg_replace(
            '~&lt;img src=&quot;/?(images/[A-Za-z0-9_\-/]+\.(?:jpe?g|png|webp|gif))&quot;(?: alt=&quot;((?:(?!&quot;).)*)&quot;)?\s*/?&gt;~',
            '<img src="/$1" alt="$2" class="my-4 h-auto max-w-full rounded-2xl">',
            e($text),
        ));
    }
}
