<?php

declare(strict_types=1);

namespace mitsuaki\horus\check\combat\autoclicker;

use mitsuaki\horus\check\Check;
use mitsuaki\horus\session\Session;
use pocketmine\event\Event;
use pocketmine\network\mcpe\protocol\DataPacket;
use pocketmine\network\mcpe\protocol\InventoryTransactionPacket;
use pocketmine\network\mcpe\protocol\LevelSoundEventPacket;
use pocketmine\network\mcpe\protocol\types\inventory\UseItemOnEntityTransactionData;
use pocketmine\network\mcpe\protocol\types\LevelSoundEvent;

class AutoClickerA extends Check {

    public function __construct() {
        parent::__construct("Checks if the player cps exceeds a certain limit.");
    }

    public function onEvent(Session $session, Event $event) : void {}

    public function onPacket(Session $session, DataPacket $packet) : void {
        if($packet instanceof InventoryTransactionPacket) {
            //equals to InventoryTransactionPacket::TYPE_USE_ITEM_ON_ENTITY
            if ($packet->trData instanceof UseItemOnEntityTransactionData) {
                if ($packet->trData->getActionType() === UseItemOnEntityTransactionData::ACTION_ATTACK) {
                    $session->addCps(); if($session->cps > 20) $this->fail($session);
                }
            }

        } else if (($packet instanceof LevelSoundEventPacket && $packet->sound === LevelSoundEvent::ATTACK_NODAMAGE)) {
            $session->addCps(); if($session->cps > 20) $this->fail($session);
        }
    }
}