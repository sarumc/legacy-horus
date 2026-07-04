<?php

declare(strict_types=1);

namespace horus\check\packet\badpackets;

use horus\check\Check;
use horus\player\PlayerSession;
use pocketmine\event\Event;
use pocketmine\network\mcpe\protocol\DataPacket;
use pocketmine\network\mcpe\protocol\PlayerAuthInputPacket;
use saru\core\player\CustomPlayer;

final class BadPacketsE extends Check
{
    // PlayerAuthInputPacket input mode constants (PMMP 5.x bit flags)
    private const ON_GROUND  = 1 << 0;
    private const START_GLIDE = 1 << 1;
    private const STOP_GLIDE  = 1 << 2;

    public function __construct()
    {
        parent::__construct('Detects spoofed input flags — claiming actions not actually possible');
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
        if (!$packet instanceof PlayerAuthInputPacket) {
            return;
        }
        $player = $session->getPlayer();
        if (!$player instanceof CustomPlayer) {
            return;
        }

        $flags = $packet->getInputFlags();
        $onGround   = ($flags & self::ON_GROUND) !== 0;
        $startGlide = ($flags & self::START_GLIDE) !== 0;
        $stopGlide  = ($flags & self::STOP_GLIDE) !== 0;

        if ($onGround && $startGlide && !$player->isGliding()) {
            $this->fail($session);
        }

        if (($startGlide || ($player->isGliding() && !$stopGlide))
            && $player->getArmorInventory()->getChestplate()->getTypeId() === 0) {
            $this->fail($session);
        }
    }
}
