<?php

declare(strict_types=1);

namespace mitsuaki\horus\processing;

use mitsuaki\horus\utils\MathsUtils;
use pocketmine\event\Event;
use pocketmine\event\server\DataPacketReceiveEvent;
use pocketmine\network\mcpe\protocol\AnimatePacket;
use pocketmine\network\mcpe\protocol\InventoryTransactionPacket;

class ClickProcessor extends Processor {

    private array $clicks = [];
    public int $cps = 0;

    public function process(Event $event) : void {
        if($event instanceof DataPacketReceiveEvent) {
            $packet = $event->getPacket();

            if($packet instanceof InventoryTransactionPacket) {
                if($packet->trData->getTypeId() === InventoryTransactionPacket::TYPE_USE_ITEM_ON_ENTITY) {
                    $time = MathsUtils::getMicroTime();
                    array_unshift($this->clicks, $time);

                    $this->cps = count(array_filter($this->clicks, function(float $t) use($time) : bool {
                        return ($time - $t) <= 1;
                    }));
                }
            }
        }
    }
}