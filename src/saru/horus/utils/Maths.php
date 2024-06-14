<?php

declare(strict_types = 1);

namespace saru\horus\utils;

use saru\core\player\SPlayer;
use saru\horus\session\PlayerSession;

final class Maths {

    public static function getAllowedDistance(SPlayer $player): float {
        return ($player->getPing() * 0.010) + $player->isOnGround() ? 4 : 6.2;
    }

    public static function getDistanceBetweenAngles(float $angle1, float $angle2): float {
        $distance = abs($angle1 - $angle2) % 360.0;
        if($distance > 180.0) $distance = 360.0 - $distance;
        return $distance;
    }
}