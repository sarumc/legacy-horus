<?php

declare(strict_types=1);

namespace mitsuaki\horus;

use mitsuaki\horus\check\CheckManager;
use mitsuaki\horus\listener\ConnectionListener;
use mitsuaki\horus\listener\DataPacketListener;
use mitsuaki\horus\listener\PlayerListener;
use mitsuaki\horus\session\SessionManager;
use pocketmine\plugin\PluginBase;
use pocketmine\utils\TextFormat;

final class Horus extends PluginBase {

    public static self $instance;
    private SessionManager $sessionMgr;
    private CheckManager $checkMgr;

    public const PREFIX = "§7(§eHorus§7) §l» §r";

    public function onLoad() : void {
        self::$instance = $this;
        $this->sessionMgr = new SessionManager($this);
        $this->checkMgr = new CheckManager();
    }

    public function onEnable() : void {
        $this->saveDefaultConfig();

        $this->getServer()->getPluginManager()->registerEvents(new ConnectionListener(), $this);
        //$this->getServer()->getPluginManager()->registerEvents(new DataPacketListener(), $this);
        $this->getServer()->getPluginManager()->registerEvents(new PlayerListener(), $this);

        $this->getLogger()->info(TextFormat::GREEN . "Horus has been successfully enabled !");
    }

    public function hasGoodTps() : bool {
        return $this->getServer()->getTicksPerSecondAverage() > 19.0;
    }

    public static function getInstance() : self {
        return self::$instance;
    }

    public function getSessionManager() : SessionManager {
        return $this->sessionMgr;
    }

    public function getCheckManager() : CheckManager {
        return $this->checkMgr;
    }
}