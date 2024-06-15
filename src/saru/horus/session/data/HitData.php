<?php

declare(strict_types = 1);

namespace saru\horus\session\data;

use saru\core\player\SPlayer;
use saru\horus\session\PlayerData;

class HitData extends PlayerData {

    public int $lastAttackTick = 0;
    public Splayer $lastEntityHit;

    public function getLastAttackTick(): int {
        return $this->lastAttackTick;
    }

    public function lastEntityHit(): SPlayer {
        return $this->lastEntityHit;
    }
}