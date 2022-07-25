<?php

declare(strict_types=1);

namespace mitsuaki\horus\listener;

use mitsuaki\horus\utils\Utils;
use pocketmine\event\Listener;
use pocketmine\event\server\DataPacketReceiveEvent;
use pocketmine\network\mcpe\protocol\serializer\PacketBatch;

class DataPacketListener extends Utils implements Listener{

    public function onReceive(DataPacketReceiveEvent $event) : void {
        $packet = $event->getPacket();
        $player = $event->getOrigin()->getPlayer();

        if($packet instanceof PacketBatch) {
            $session = $this->getHorus()->getSessionManager()->getSession($player);

            $session?->clickProcessor->process($event);
        }
    }
}