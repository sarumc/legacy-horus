<?php

declare(strict_types=1);

namespace horus\check\movement\speed;

use horus\check\Check;
use horus\player\PlayerSession;
use pocketmine\event\Event;
use pocketmine\event\player\PlayerMoveEvent;
use pocketmine\network\mcpe\protocol\DataPacket;
use saru\core\player\CustomPlayer;

use function abs;

final class SpeedB extends Check
{
    private float $lastDelta = 0.0;

    public function __construct()
    {
        parent::__construct('Detects strafe/omnisprint — instant direction changes at high speed');
    }

    public function getMaxViolations(): int
    {
        return 7;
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

        $from = $event->getFrom();
        $to   = $event->getTo();
        $dx   = $to->x - $from->x;
        $dz   = $to->z - $from->z;

        $currentAngle = atan2($dz, $dx);
        $delta = abs($currentAngle - $this->lastDelta);
        $this->lastDelta = $currentAngle;

        // Impossible strafe: >90° direction change in one tick at speed
        if ($delta > 1.57 && ($dx * $dx + $dz * $dz) > 0.1) { // pi/2 rad
            $this->fail($session);
        }
    }

    public function onPacket(PlayerSession $session, DataPacket $packet): void
    {
    }
}
