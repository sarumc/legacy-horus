<?php

declare(strict_types=1);

namespace mitsuaki\horus\listener;

use mitsuaki\horus\utils\Utils;
use pocketmine\event\Listener;
use pocketmine\event\server\DataPacketReceiveEvent;
use pocketmine\network\mcpe\protocol\AnimatePacket;

class DataPacketListener extends Utils implements Listener{

    public function onReceive(DataPacketReceiveEvent $event) : void {
        $player = $event->getOrigin()->getPlayer();
        $packet = $event->getPacket();

        if($packet instanceof AnimatePacket) {
            $session = $this->getHorus()->getSessionManager()->getSession($player);

            $session?->clickProcessor->process($event);
        }
    }
}