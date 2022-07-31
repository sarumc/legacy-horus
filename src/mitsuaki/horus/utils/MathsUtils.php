<?php

declare(strict_types=1);

namespace mitsuaki\horus\utils;

use pocketmine\player\Player;

final class MathsUtils {

    public function getAllowedDistance(Player $damager): float {
        $projected = $damager->isOnGround() ? 4 : 6.2;

        return ($damager->getNetworkSession()->getPing() * 0.010) + $projected;
    }
}