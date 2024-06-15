<?php

declare(strict_types = 1);

namespace saru\horus\check;

use saru\horus\check\combat\autoclicker\AutoClickerA;
use saru\horus\check\combat\autoclicker\AutoClickerB;
use saru\horus\check\combat\autoclicker\AutoClickerC;
use saru\horus\check\combat\autoclicker\AutoClickerD;
use saru\horus\check\combat\autoclicker\AutoClickerE;
use saru\horus\check\combat\killaura\KillAuraA;
use saru\horus\check\combat\killaura\KillAuraB;
use saru\horus\check\combat\reach\ReachA;
use saru\horus\check\combat\reach\ReachB;
use saru\horus\check\misc\ChatFilter;

final class CheckManager {

    /** @var Check[] */
    private array $checks = [];

    public function __construct() {
        $this->checks["ReachA"] = new ReachA();
        $this->checks["ReachB"] = new ReachB();

        $this->checks["KillAuraA"] = new KillAuraA();
        $this->checks["KillAuraB"] = new KillAuraB();

        $this->checks["AutoClickerA"] = new AutoClickerA();
        $this->checks["AutoClickerB"] = new AutoClickerB();
        $this->checks["AutoClickerC"] = new AutoClickerC();
        $this->checks["AutoClickerD"] = new AutoClickerD();
        $this->checks["AutoClickerE"] = new AutoClickerE();

        $this->checks["ChatFilter"] = new ChatFilter();
    }

    /**
     * Retrieves a Check object by its class name.
     *
     * @param Check $className The class name of the Check to retrieve.
     * @return Check|null The Check object if found, or null if not found.
     */
    public function getCheckByClass(Check $className) : ?Check {
        foreach ($this->checks as $check) {
            if(get_class($check) === $className) {
                return $check;
            }
        }

        return null;
    }

    /**
     * Retrieves a Check object by its name.
     *
     * @param string $name The name of the check.
     * @return Check|null The Check object if found, or null if not found.
     */
    public function getCheckByName(string $name) : ?Check {
        return $this->checks[$name];
    }

    /**
     * Retrieves all the registered checks.
     *
     * @return Check[] The registered Check objects.
     */
    public function getChecks() : array {
        return $this->checks;
    }
}