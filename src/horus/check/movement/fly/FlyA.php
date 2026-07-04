<?php

declare(strict_types=1);

namespace horus\check\movement\fly;

use horus\check\Check;
use horus\player\PlayerSession;
use pocketmine\event\Event;
use pocketmine\event\player\PlayerMoveEvent;
use pocketmine\network\mcpe\protocol\DataPacket;
use saru\core\player\CustomPlayer;

final class FlyA extends Check
{
    public function __construct()
    {
        parent::__construct('Detects illegal flight without being on ground or in creative');
    }

    public function getMaxViolations(): int
    {
        return 8;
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

        $from = $event->getFrom();
        $to   = $event->getTo();
        $dy   = $to->y - $from->y;

        // Ascending or hovering without being on ground
        if ($dy >= -0.001 && !$player->isOnGround() && !$player->isSwimming() && !$player->isGliding()) {
            $this->fail($session);
        }
    }

    public function onPacket(PlayerSession $session, DataPacket $packet): void
    {
    }
}
