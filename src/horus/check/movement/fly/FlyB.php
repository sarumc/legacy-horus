<?php

declare(strict_types=1);

namespace horus\check\movement\fly;

use horus\check\Check;
use horus\player\PlayerSession;
use pocketmine\event\Event;
use pocketmine\event\player\PlayerMoveEvent;
use pocketmine\network\mcpe\protocol\DataPacket;
use saru\core\player\CustomPlayer;

use function abs;

final class FlyB extends Check
{
    public function __construct()
    {
        parent::__construct('Detects sudden large vertical jumps without damage/pearl');
    }

    public function getMaxViolations(): int
    {
        return 5;
    }

    public function onEvent(PlayerSession $session, Event $event): void
    {
        if (!$event instanceof PlayerMoveEvent) {
            return;
        }
        $player = $session->getPlayer();
        if (!$player instanceof CustomPlayer) {
            return;
        }
        if ($player->isCreative() || $player->isSpectator()) {
            return;
        }
        if ($player->isOnGround()) {
            return;
        }

        $from = $event->getFrom();
        $to   = $event->getTo();
        $dy   = abs($to->y - $from->y);

        // Large vertical delta not explained by movement mechanics
        if ($dy > 1.5 && !$player->isOnGround()) {
            $this->fail($session);
        }
    }

    public function onPacket(PlayerSession $session, DataPacket $packet): void
    {
    }
}
