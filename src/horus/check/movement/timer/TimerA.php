<?php

declare(strict_types=1);

namespace horus\check\movement\timer;

use horus\check\Check;
use horus\player\PlayerSession;
use pocketmine\event\Event;
use pocketmine\network\mcpe\protocol\DataPacket;
use pocketmine\network\mcpe\protocol\PlayerAuthInputPacket;

use function microtime;

final class TimerA extends Check
{
    private float $lastTick = 0.0;

    public function __construct()
    {
        parent::__construct('Detects game-speed manipulation via tick-rate analysis');
    }

    public function getMaxViolations(): int
    {
        return 6;
    }

    public function onEvent(PlayerSession $session, Event $event): void
    {
    }

    public function onPacket(PlayerSession $session, DataPacket $packet): void
    {
        if (!$packet instanceof PlayerAuthInputPacket) {
            return;
        }

        $now = microtime(true);
        if ($this->lastTick === 0.0) {
            $this->lastTick = $now;
            return;
        }

        $delta = $now - $this->lastTick;
        $this->lastTick = $now;

        // Normal tick interval is ~0.05s (20 TPS). Timer cheat sends packets faster.
        if ($delta < 0.025) {
            $this->fail($session);
        }
    }
}
