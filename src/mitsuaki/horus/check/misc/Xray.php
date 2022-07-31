<?php

declare(strict_types=1);

namespace mitsuaki\horus\check\misc;

use mitsuaki\horus\check\Check;
use mitsuaki\horus\session\Session;
use pocketmine\event\Event;
use pocketmine\network\mcpe\protocol\DataPacket;

class Xray extends Check {

    public function __construct() {
        parent::__construct("Prevent the usage of xray on the server");
    }

    public function onEvent(Session $session, Event $event) : void {
        $event->
    }

    public function onPacket(Session $session, DataPacket $packet) : void {}
}