<?php

declare(strict_types=1);

namespace horus\check\packet\badpackets;

use horus\check\Check;
use horus\player\PlayerSession;
use pocketmine\event\Event;
use pocketmine\network\mcpe\protocol\DataPacket;
use pocketmine\network\mcpe\protocol\PlayerAuthInputPacket;
use pocketmine\network\mcpe\protocol\MovePlayerPacket;
use saru\core\player\CustomPlayer;

use function abs;

final class BadPacketsA extends Check
{
    public function __construct()
    {
        parent::__construct('Detects invalid/malformed packets — pitch out of range, impossible positions');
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
        $player = $session->getPlayer();
        if (!$player instanceof CustomPlayer) {
            return;
        }

        if ($packet instanceof MovePlayerPacket) {
            if (abs($packet->pitch) > 91 || abs($packet->yaw) > 361) {
                $this->fail($session);
            }
        }

        if ($packet instanceof PlayerAuthInputPacket) {
            $pos = $packet->getPosition();
            if (abs($pos->getY()) > 512 || abs($pos->getX()) > 60000000 || abs($pos->getZ()) > 60000000) {
                $this->fail($session);
            }
        }
    }
}
