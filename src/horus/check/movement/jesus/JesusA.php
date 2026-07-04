<?php

declare(strict_types=1);

namespace horus\check\movement\jesus;

use horus\check\Check;
use horus\player\PlayerSession;
use pocketmine\block\BlockTypeIds;
use pocketmine\event\Event;
use pocketmine\event\player\PlayerMoveEvent;
use pocketmine\network\mcpe\protocol\DataPacket;
use pocketmine\world\format\Chunk;
use saru\core\player\CustomPlayer;

final class JesusA extends Check
{
    public function __construct()
    {
        parent::__construct('Detects Jesus — walking on water/lava surface');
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

        $to = $event->getTo();
        $world = $to->getWorld();
        $bx = $to->getFloorX();
        $bz = $to->getFloorZ();

        if (!$world->isChunkLoaded($bx >> Chunk::COORD_BIT_SIZE, $bz >> Chunk::COORD_BIT_SIZE)) {
            return;
        }

        $blockBelow = $world->getBlockAt($bx, $to->getFloorY() - 1, $bz);
        $blockIn    = $world->getBlockAt($bx, $to->getFloorY(), $bz);

        $isLiquid = fn (int $id) => $id === BlockTypeIds::WATER || $id === BlockTypeIds::FLOWING_WATER
            || $id === BlockTypeIds::LAVA || $id === BlockTypeIds::FLOWING_LAVA;

        if ($isLiquid($blockBelow->getTypeId()) || $isLiquid($blockIn->getTypeId())) {
            $dy = $to->y - $event->getFrom()->y;
            if ($dy > -0.05) {
                $this->fail($session);
            }
        }
    }

    public function onPacket(PlayerSession $session, DataPacket $packet): void
    {
    }
}
