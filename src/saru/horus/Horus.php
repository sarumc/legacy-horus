<?php

declare(strict_types=1);

namespace saru\horus;

use pocketmine\utils\SingletonTrait;
use saru\core\Core;
use saru\horus\check\CheckManager;
use saru\horus\listener\PlayerListener;
use saru\horus\listener\SessionListener;
use saru\horus\session\PlayerSessionManager;

final class Horus extends Core {
    use SingletonTrait;

    private PlayerSessionManager $sessionManager;
    private CheckManager $checkManager;

    public function onLoad() : void {
        self::setInstance($this);

        $this->checkManager = new CheckManager();
        $this->sessionManager = new PlayerSessionManager($this);
    }

    public function onEnable() : void {
        $this->getServer()->getPluginManager()->registerEvents(new SessionListener(), $this);
        $this->getServer()->getPluginManager()->registerEvents(new PlayerListener(), $this);
    }

    public function getSessionManager() : PlayerSessionManager{
        return $this->sessionManager;
    }

    public function getCheckManager() : CheckManager {
        return $this->checkManager;
    }

    public function hasGoodTps() : bool {
        return $this->getServer()->getTicksPerSecondAverage() > 19.0;
    }
}