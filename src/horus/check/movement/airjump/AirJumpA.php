<?php

declare(strict_types=1);

namespace horus\check\movement\airjump;

use horus\check\Check;
use horus\player\PlayerSession;
use pocketmine\event\Event;
use pocketmine\event\player\PlayerMoveEvent;
use pocketmine\network\mcpe\protocol\DataPacket;
use saru\core\player\CustomPlayer;

final class AirJumpA extends Check
{
    public function __construct()
    {
        parent::__construct('Detects AirJump — jumping while not on ground without climbing');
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
        if ($player->getAllowFlight()) {
            return;
        }

        $dy = $event->getTo()->y - $event->getFrom()->y;

        // In air, not climbing: Y should only decrease (gravity). Increase = air jump.
        if ($dy > 0.42 && !$player->isOnGround()) {
            $this->fail($session);
        }
    }

    public function onPacket(PlayerSession $session, DataPacket $packet): void
    {
    }
}
