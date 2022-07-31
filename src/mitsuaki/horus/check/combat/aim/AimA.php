<?php

declare(strict_types=1);

namespace mitsuaki\horus\check\combat\aim;

use mitsuaki\horus\check\Check;
use mitsuaki\horus\session\Session;
use pocketmine\event\Event;
use pocketmine\event\player\PlayerMoveEvent;
use pocketmine\network\mcpe\protocol\DataPacket;

class AimA extends Check {

    public function __construct() {
        parent::__construct("Checks if the player aim is suspicious");
    }

    public function onEvent(Session $session, Event $event) : void {
        if(!$event instanceof PlayerMoveEvent) return;
    }

    public function onPacket(Session $session, DataPacket $packet) : void {}
}