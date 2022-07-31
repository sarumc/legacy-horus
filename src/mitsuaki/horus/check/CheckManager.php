<?php

declare(strict_types=1);

namespace mitsuaki\horus\check;

use mitsuaki\horus\check\combat\autoclicker\AutoClickerA;
use mitsuaki\horus\check\combat\reach\ReachA;
use mitsuaki\horus\check\combat\SwitchCombo;
use mitsuaki\horus\check\misc\ChatFilter;
use mitsuaki\horus\check\misc\Xray;
use mitsuaki\horus\check\reach\ReachB;
use mitsuaki\horus\utils\Utils;

final class CheckManager extends Utils {

    /** @var Check[] */
    private array $checks = [];

    public function __construct() {
        //combat checks
        $this->checks["ReachA"] = new ReachA();
        $this->checks["ReachB"] = new ReachB();

        $this->checks["AutoClickerA"] = new AutoClickerA();
        $this->checks["SwitchCombo"] = new SwitchCombo();

        //misc checks
        $this->checks["ChatFilter"] = new ChatFilter();
        $this->checks["Xray"] = new Xray();
    }

    public function getAllCheck() : array {
        return $this->checks;
    }
}