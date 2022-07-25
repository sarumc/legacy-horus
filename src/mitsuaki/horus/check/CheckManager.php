<?php

declare(strict_types=1);

namespace mitsuaki\horus\check;

use mitsuaki\horus\check\combat\autoclicker\AutoClickerA;
use mitsuaki\horus\check\combat\reach\ReachA;

final class CheckManager {

    /** @var Check[] */
    private array $checks = [];

    public function __construct() {
        $this->checks["ReachA"] = new ReachA();
        $this->checks["AutoClickerA"] = new AutoClickerA();
    }

    public function getAllCheck() : array {
        return $this->checks;
    }
}