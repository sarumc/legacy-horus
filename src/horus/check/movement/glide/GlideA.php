<?php

declare(strict_types=1);

namespace horus\check\movement\glide;

use horus\check\Check;
use horus\player\PlayerSession;
use pocketmine\event\Event;
use pocketmine\event\player\PlayerMoveEvent;
use pocketmine\network\mcpe\protocol\DataPacket;
use saru\core\player\CustomPlayer;

use function abs;

final class GlideA extends Check
{
    public function __construct()
    {
        parent::__construct('Detects glide/slow-fall — very slow descent not explained by mechanics');
    }

    public function getMaxViolations(): int
    {
        return 6;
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
        if ($player->isGliding() || $player->getAllowFlight()) {
            return;
        }

        $dy = $event->getTo()->y - $event->getFrom()->y;

        // Normal falling is ~-0.08 per tick accelerating. Gliding is near-zero.
        if ($dy < 0 && abs($dy) < 0.012) {
            $this->fail($session);
        }
    }

    public function onPacket(PlayerSession $session, DataPacket $packet): void
    {
    }
}
