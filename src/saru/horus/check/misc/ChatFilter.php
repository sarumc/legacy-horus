<?php

declare(strict_types = 1);

namespace saru\horus\check\misc;

use pocketmine\event\Event;
use pocketmine\event\player\PlayerChatEvent;
use pocketmine\network\mcpe\protocol\DataPacket;
use saru\horus\check\Check;
use saru\horus\session\PlayerSession;
use saru\horus\utils\Chat;

final class ChatFilter extends Check {

    public function __construct() {
        parent::__construct("Filter the chat..");
    }

    public function getMaxViolations() : int {
        return 3;
    }

    public function onEvent(PlayerSession $session, Event $event) : void {
        if(!$event instanceof PlayerChatEvent) return;

        if(!Chat::checkMessage($session->player, $event->getMessage())) {
            $event->cancel();
        }
    }

    public function onPacket(PlayerSession $session, DataPacket $packet) : void {}
}