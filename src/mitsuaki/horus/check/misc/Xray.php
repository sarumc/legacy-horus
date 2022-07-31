<?php

declare(strict_types=1);

namespace mitsuaki\horus\check\misc;

use mitsuaki\horus\check\Check;
use mitsuaki\horus\session\Session;
use pocketmine\event\Event;
use pocketmine\event\server\DataPacketSendEvent;
use pocketmine\math\Vector3;
use pocketmine\network\mcpe\protocol\DataPacket;
use pocketmine\network\mcpe\protocol\UpdateBlockPacket;
use pocketmine\world\World;

class Xray extends Check {

    public function __construct() {
        parent::__construct("Prevent the usage of xray on the server");
    }

    public function onEvent(Session $session, Event $event) : void {
        if($event instanceof DataPacketSendEvent) {
            $applyableTargets = [];

            foreach ($event->getTargets() as $target) {
                $world = $target->getPlayer()?->getWorld();
                if (!($world instanceof World)) continue;

                $applyableTargets[] = $target;
            }

            if (count($applyableTargets) === 0) return;

            $packets = $event->getPackets();
            foreach ($packets as $packet) {
                if (!$packet instanceof UpdateBlockPacket) continue;
                $blockPosition = new Vector3($packet->blockPosition->getX(), $packet->blockPosition->getY(), $packet->blockPosition->getZ());
                foreach ($blockPosition->sides() as $vector) {
                    $vectors = array_merge([$vector], $vector->sidesArray());
                    foreach ($applyableTargets as $target) {
                        $world = $target->getPlayer()?->getWorld();
                        assert($world instanceof World);
                        foreach ($world->createBlockUpdatePackets($vectors) as $updateBlockPacket) {
                            $target->addToSendBuffer($updateBlockPacket);
                        }
                    }
                }
            }
        }
    }

    public function onPacket(Session $session, DataPacket $packet) : void {}
}