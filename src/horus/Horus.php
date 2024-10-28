<?php

declare(strict_types=1);

namespace horus;

use horus\check\CheckManager;
use horus\listener\PlayerListener;
use horus\listener\SessionListener;
use horus\session\PlayerSessionManager;
use pocketmine\plugin\PluginBase;
use pocketmine\utils\SingletonTrait;

final class Horus extends PluginBase {
    use SingletonTrait;

	public const PREFIX = __CLASS__;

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