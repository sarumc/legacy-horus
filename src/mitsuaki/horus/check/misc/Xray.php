<?php

declare(strict_types=1);

namespace mitsuaki\horus\check\misc;

use mitsuaki\horus\check\Check;
use mitsuaki\horus\session\Session;
use pocketmine\event\Event;
use pocketmine\network\mcpe\protocol\DataPacket;

class Xray extends Check {

    public function getMaxViolations() : int {
        return 10;
    }

    public function checkEvent(Session $session, Event $event) : void {
        // TODO: Implement checkEvent() method.
    }

    public function checkClientPacket(Session $session, DataPacket $packet) : void {
        // TODO: Implement checkClientPacket() method.
    }

    public function checkServerPacket(Session $session, DataPacket $packet) : void {
        // TODO: Implement checkServerPacket() method.
    }
}