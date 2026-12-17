<?php

namespace App\Support;

/** Is the office open right now? The clock is the one in Kigali, wherever the visitor is. */
class Hours
{
    public static function now(): string
    {
        $time = now('Africa/Kigali')->format('H:i');
        ['opens' => $opens, 'closes' => $closes] = config('africar');

        return $time >= $opens && $time < $closes ? "Open until $closes" : "Opens at $opens";
    }
}
