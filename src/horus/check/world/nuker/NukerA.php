<?php

declare(strict_types=1);

namespace horus\check\world\nuker;

use horus\check\Check;
use horus\player\PlayerSession;
use pocketmine\event\block\BlockBreakEvent;
use pocketmine\event\Event;
use pocketmine\network\mcpe\protocol\DataPacket;
use saru\core\player\CustomPlayer;

final class NukerA extends Check
{
    private int $breaks = 0;
    private int $tickCounter = 0;
    private float $windowStart = 0.0;

    public function __construct()
    {
        parent::__construct('Detects Nuker — breaking blocks too fast');
    }

    public function getMaxViolations(): int
    {
        return 5;
    }

    public function onEvent(PlayerSession $session, Event $event): void
    {
        if (!$event instanceof BlockBreakEvent) {
            return;
        }

        // Throttle: only sample every 2nd break event
        if (++$this->tickCounter % 2 !== 0) {
            return;
        }

        $player = $session->getPlayer();
        if (!$player instanceof CustomPlayer) {
            return;
        }
        if ($player->isCreative() || $player->isSpectator()) {
            return;
        }

        $now = microtime(true);
        if ($now - $this->windowStart > 1.0) {
            $this->windowStart = $now;
            $this->breaks = 0;
        }

        $this->breaks++;

        if ($this->breaks > 8) {
            $this->fail($session);
            $event->cancel();
        }
    }

    public function onPacket(PlayerSession $session, DataPacket $packet): void
    {
    }
}
