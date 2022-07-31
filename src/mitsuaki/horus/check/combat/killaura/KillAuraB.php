<?php

declare(strict_types=1);

namespace mitsuaki\horus\check\combat\killaura;

use mitsuaki\horus\check\Check;
use mitsuaki\horus\session\Session;
use pocketmine\event\Event;
use pocketmine\network\mcpe\protocol\AnimatePacket;
use pocketmine\network\mcpe\protocol\DataPacket;
use pocketmine\network\mcpe\protocol\InventoryTransactionPacket;
use pocketmine\network\mcpe\protocol\types\inventory\UseItemOnEntityTransactionData;

class KillAuraB extends Check {

    private int $lastSwingTick = 0;

    public function __construct() {
        parent::__construct("Checks if the player is attacking without swing their arm.");
    }

    public function onEvent(Session $session, Event $event) : void {}

    public function onPacket(Session $session, DataPacket $packet) : void {
        if($packet instanceof InventoryTransactionPacket) {
            if($packet->trData instanceof UseItemOnEntityTransactionData) {
                if($packet->trData->getActionType() === UseItemOnEntityTransactionData::ACTION_ATTACK) {
                    if(($this->getServer()->getTick() - $this->lastSwingTick) > 3 && $this->lastSwingTick !== 0) $this->fail($session);
                }
            }
        } else if($packet instanceof AnimatePacket && $packet->action === AnimatePacket::ACTION_SWING_ARM) {
            $this->lastSwingTick = $this->getServer()->getTick();
        }
    }
}