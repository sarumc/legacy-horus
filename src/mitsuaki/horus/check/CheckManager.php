<?php

declare(strict_types=1);

namespace mitsuaki\horus\check;

use mitsuaki\horus\check\combat\autoclicker\AutoClickerA;
use mitsuaki\horus\check\combat\reach\ReachA;
use mitsuaki\horus\check\combat\SwitchCombo;
use mitsuaki\horus\misc\ChatFilter;
use mitsuaki\horus\utils\Utils;

final class CheckManager extends Utils {

    /** @var Check[] */
    private array $checks = [];

    public function __construct() {
        $this->checks["ReachA"] = new ReachA();
        $this->checks["AutoClickerA"] = new AutoClickerA();
        $this->checks["SwitchCombo"] = new SwitchCombo();
        $this->checks["ChatFilter"] = new ChatFilter();
    }

    public function getAllCheck() : array {
        return $this->checks;
    }
}