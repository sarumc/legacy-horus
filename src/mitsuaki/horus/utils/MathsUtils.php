<?php

declare(strict_types=1);

namespace mitsuaki\horus\utils;

final class MathsUtils {

    public static function getMicroTime() : float {
        $mt = explode(" ", microtime(true));
        return ((float)$mt[1] * 1000 + round($mt[0] * 1000));
    }


}