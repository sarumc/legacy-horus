<?php

declare(strict_types = 1);

namespace saru\horus\session\data;

use saru\horus\session\PlayerData;

final class ClickData extends PlayerData {

    public int $cps = 0;
    public array $clicks = [];

    public function &getClicks(): array {
        return $this->clicks; // Reference return
    }

    public function getCps(): int {
        return $this->cps;
    }

    public function addCps(): void {
        $time = microtime(true);
        array_unshift($this->clicks, );

        $this->cps = count(array_filter($this->clicks, function (float $t) use ($time): bool {
            return ($time - $t) <= 1;
        }));
    }
}