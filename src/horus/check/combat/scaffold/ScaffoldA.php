<?php

declare(strict_types=1);

namespace horus\check\combat\scaffold;

use horus\check\Check;
use horus\player\PlayerSession;
use pocketmine\event\Event;
use pocketmine\event\player\PlayerMoveEvent;
use pocketmine\network\mcpe\protocol\DataPacket;
use saru\core\player\CustomPlayer;

use function microtime;

final class ScaffoldA extends Check
{
    private int $blockPlaces = 0;
    private float $windowStart = 0.0;

    public function __construct()
    {
        parent::__construct('Detects Scaffold — placing blocks too fast while moving at edges');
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

        $from = $event->getFrom();
        $to   = $event->getTo();

        $isOnEdge = false;
        $world = $to->getWorld();
        $x = $to->getFloorX();
        $z = $to->getFloorZ();
        for ($dx = -1; $dx <= 1; $dx++) {
            for ($dz = -1; $dz <= 1; $dz++) {
                if ($dx === 0 && $dz === 0) {
                    continue;
                }
                if (!$world->getBlockAt($x + $dx, $to->getFloorY() - 1, $z + $dz)->isSolid()) {
                    $isOnEdge = true;
                    break 2;
                }
            }
        }

        $now = microtime(true);
        if ($now - $this->windowStart > 0.5) {
            $this->windowStart = $now;
            $this->blockPlaces = 0;
        }

        // Scaffold = high CPS while moving on edges
        if ($isOnEdge && (($to->x - $from->x) ** 2 + ($to->z - $from->z) ** 2) > 0.01) {
            $this->blockPlaces++;
            if ($this->blockPlaces > 6) {
                $this->fail($session);
            }
        }
    }

    public function onPacket(PlayerSession $session, DataPacket $packet): void
    {
    }
}
