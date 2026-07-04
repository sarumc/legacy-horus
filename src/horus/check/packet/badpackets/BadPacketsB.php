<?php

declare(strict_types=1);

namespace horus\check\packet\badpackets;

use horus\check\Check;
use horus\player\PlayerSession;
use pocketmine\event\Event;
use pocketmine\network\mcpe\protocol\DataPacket;
use pocketmine\network\mcpe\protocol\PlayerAuthInputPacket;
use pocketmine\network\mcpe\protocol\MovePlayerPacket;

use function microtime;

final class BadPacketsB extends Check
{
    private int $authCount = 0;
    private float $windowStart = 0.0;

    public function __construct()
    {
        parent::__construct('Detects packet spam — too many auth/move packets per tick window');
    }

    public function getMaxViolations(): int
    {
        return 5;
    }

    public function onEvent(PlayerSession $session, Event $event): void
    {
    }

    public function onPacket(PlayerSession $session, DataPacket $packet): void
    {
        if (!$packet instanceof PlayerAuthInputPacket && !$packet instanceof MovePlayerPacket) {
            return;
        }

        $now = microtime(true);
        if ($now - $this->windowStart > 0.05) {
            $this->windowStart = $now;
            $this->authCount = 0;
        }

        if (++$this->authCount > 4) {
            $this->fail($session);
        }
    }
}
