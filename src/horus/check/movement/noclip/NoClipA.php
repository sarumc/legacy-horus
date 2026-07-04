<?php

declare(strict_types=1);

namespace horus\check\movement\noclip;

use horus\check\Check;
use horus\player\PlayerSession;
use pocketmine\block\BlockTypeIds;
use pocketmine\event\Event;
use pocketmine\event\player\PlayerMoveEvent;
use pocketmine\network\mcpe\protocol\DataPacket;
use pocketmine\world\format\Chunk;
use saru\core\player\CustomPlayer;

final class NoClipA extends Check
{
    private int $tickCounter = 0;

    public function __construct()
    {
        parent::__construct('Detects phasing through solid blocks');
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

        // Throttle: check every 4th move event per player
        if (++$this->tickCounter % 4 !== 0) {
            return;
        }

        $player = $session->getPlayer();
        if (!$player instanceof CustomPlayer) {
            return;
        }
        if ($player->isCreative() || $player->isSpectator()) {
            return;
        }

        $to = $event->getTo();
        $world = $to->getWorld();
        $x = $to->getFloorX();
        $y = $to->getFloorY();
        $z = $to->getFloorZ();

        if (!$world->isChunkLoaded($x >> Chunk::COORD_BIT_SIZE, $z >> Chunk::COORD_BIT_SIZE)) {
            return;
        }

        $block = $world->getBlockAt($x, $y, $z);
        if ($block->isSolid() && $block->getTypeId() !== BlockTypeIds::COBWEB) {
            $this->fail($session);
        }
        $blockAbove = $world->getBlockAt($x, (int)($y + 1.8), $z);
        if ($blockAbove->isSolid()) {
            $this->fail($session);
        }
    }

    public function onPacket(PlayerSession $session, DataPacket $packet): void
    {
    }
}
