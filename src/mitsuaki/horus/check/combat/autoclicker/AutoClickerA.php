<?php

declare(strict_types=1);

namespace mitsuaki\horus\check\combat\autoclicker;

use mitsuaki\horus\check\Check;
use mitsuaki\horus\session\Session;
use pocketmine\event\Event;
use pocketmine\network\mcpe\protocol\DataPacket;

class AutoClickerA extends Check {

    public function __construct() {
        parent::__construct("Checks if the player cps exceeds a certain limit.");
    }

    public function getMaxViolations() : int {
        return 15;
    }

    public function checkEvent(Session $session, Event $event) : void { }

    public function checkClientPacket(Session $session, DataPacket $packet) : void {
         if($session->clickProcessor->cps > 20) $this->fail($session);
    }

    public function checkServerPacket(Session $session, DataPacket $packet) : void {}
}