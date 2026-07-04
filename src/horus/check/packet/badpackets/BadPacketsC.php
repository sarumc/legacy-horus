<?php

declare(strict_types=1);

namespace horus\check\packet\badpackets;

use horus\check\Check;
use horus\player\PlayerSession;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\Event;
use pocketmine\network\mcpe\protocol\DataPacket;
use saru\core\player\CustomPlayer;

final class BadPacketsC extends Check
{
    public function __construct()
    {
        parent::__construct('Detects self-damage / auto-damage packets — impossible attacker');
    }

    public function getMaxViolations(): int
    {
        return 5;
    }

    public function onEvent(PlayerSession $session, Event $event): void
    {
        if (!$event instanceof EntityDamageByEntityEvent) {
            return;
        }

        $atk = $event->getDamager();
        $vic = $event->getEntity();

        if (!$vic instanceof CustomPlayer) {
            return;
        }
        if (!$atk instanceof CustomPlayer) {
            return;
        }

        // Self-damage via packet spoof
        if ($atk->getUUID() === $vic->getUUID()) {
            $this->fail($session);
            $event->cancel();
            return;
        }

        // Attacker too far to have hit
        if ($atk->getPosition()->distance($vic->getPosition()) > 8.0) {
            $this->fail($session);
            $event->cancel();
        }
    }

    public function onPacket(PlayerSession $session, DataPacket $packet): void
    {
    }
}
