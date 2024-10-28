<?php

declare(strict_types = 1);

namespace horus\check\misc;

use horus\check\Check;
use horus\session\PlayerSession;
use horus\utils\Chat;
use pocketmine\event\Event;
use pocketmine\event\player\PlayerChatEvent;
use pocketmine\network\mcpe\protocol\DataPacket;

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