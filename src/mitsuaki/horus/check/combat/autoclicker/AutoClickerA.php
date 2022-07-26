<?php

declare(strict_types=1);

namespace mitsuaki\horus\check\combat\autoclicker;

use mitsuaki\horus\check\Check;
use mitsuaki\horus\session\Session;
use mitsuaki\horus\utils\MathsUtils;
use pocketmine\event\Event;
use pocketmine\network\mcpe\protocol\DataPacket;
use pocketmine\network\mcpe\protocol\InventoryTransactionPacket;
use pocketmine\network\mcpe\protocol\types\inventory\UseItemOnEntityTransactionData;

class AutoClickerA extends Check {

    public function __construct() {
        parent::__construct("Checks if the player cps exceeds a certain limit.");
    }

    public function getMaxViolations() : int {
        return 15;
    }

    public function checkEvent(Session $session, Event $event) : void {}

    public function checkClientPacket(Session $session, DataPacket $packet) : void {
        if($packet instanceof InventoryTransactionPacket) {
            if($packet->trData instanceof UseItemOnEntityTransactionData) {
                if($packet->trData->getActionType() === UseItemOnEntityTransactionData::ACTION_ATTACK) {
                    $time = MathsUtils::getMicroTime();
                    array_unshift($session->clicks, $time);

                    $cps = count(array_filter($session->clicks, function(float $t) use($time) : bool {
                        return ($time - $t) <= 1;
                    }));

                    if($cps > 20) $this->fail($session);
                }
            }
        }
    }

    public function checkServerPacket(Session $session, DataPacket $packet) : void {}
}