<?php

declare(strict_types = 1);

namespace horus\session\data;

use horus\session\PlayerData;
use pocketmine\player\Player;

class HitData extends PlayerData {

    public int $lastAttackTick = 0;
    public Player $lastEntityHit;

    public function getLastAttackTick(): int {
        return $this->lastAttackTick;
    }

    public function lastEntityHit(): Player {
        return $this->lastEntityHit;
    }
}