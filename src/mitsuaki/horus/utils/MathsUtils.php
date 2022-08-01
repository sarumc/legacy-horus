<?php

declare(strict_types=1);

namespace mitsuaki\horus\utils;

use pocketmine\player\Player;

final class MathsUtils {

    public function getDistanceBetweenAngles(float $angle1, float $angle2) : int {
        $distance = abs($angle1 - $angle2) % 360.0;
        if ($distance > 180.0) $distance = 360.0 - $distance;
        return $distance;
    }
}