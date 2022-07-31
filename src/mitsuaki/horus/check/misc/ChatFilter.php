<?php

declare(strict_types=1);

namespace mitsuaki\horus\misc;

use mitsuaki\horus\check\Check;
use mitsuaki\horus\session\Session;
use mitsuaki\horus\utils\ChatUtils;
use pocketmine\event\Event;
use pocketmine\event\player\PlayerChatEvent;
use pocketmine\network\mcpe\protocol\DataPacket;

class ChatFilter extends Check {

    public function __construct() {
        parent::__construct("Filter the chat..");
    }

    public function getMaxViolations() : int {
        return 15;
    }

    public function checkEvent(Session $session, Event $event) : void {
        if($event instanceof PlayerChatEvent) {
            if((new ChatUtils())->checkMessage($session->getPlayer(), $event->getMessage())) {
                $this->fail($session);
            }
        }
    }

    public function checkClientPacket(Session $session, DataPacket $packet) : void {}
    public function checkServerPacket(Session $session, DataPacket $packet) : void {}
}