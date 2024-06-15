<?php

declare(strict_types=1);

namespace saru\horus\check\combat\autoclicker;

use pocketmine\event\Event;
use pocketmine\network\mcpe\protocol\DataPacket;
use pocketmine\network\mcpe\protocol\InventoryTransactionPacket;
use pocketmine\network\mcpe\protocol\LevelSoundEventPacket;
use pocketmine\network\mcpe\protocol\types\inventory\UseItemOnEntityTransactionData;
use pocketmine\network\mcpe\protocol\types\LevelSoundEvent;
use saru\horus\check\Check;
use saru\horus\session\PlayerSession;

class AutoClickerA extends Check {

    public function __construct() {
        parent::__construct("Amount of clicks per second goes above a defined limit");
    }

    public function getMaxViolations(): int {
        return 5;
    }

    public function onEvent(PlayerSession $session, Event $event) : void {}

    public function onPacket(PlayerSession $session, DataPacket $packet) : void {
        if($packet instanceof InventoryTransactionPacket) {
            if ($packet->trData instanceof UseItemOnEntityTransactionData) {
                if ($packet->trData->getActionType() === UseItemOnEntityTransactionData::ACTION_ATTACK) {
                    $session->clickData->addCps(); if($session->clickData->getCps() > 20) $this->fail($session);
                }
            }

        } else if (($packet instanceof LevelSoundEventPacket && $packet->sound === LevelSoundEvent::ATTACK_NODAMAGE)) {
            $session->clickData->addCps(); if($session->clickData->getCps() > 20) $this->fail($session);
        }
    }
}