<?php

declare(strict_types=1);

namespace saru\horus\check\combat\killaura;

use pocketmine\event\Event;
use pocketmine\network\mcpe\protocol\AnimatePacket;
use pocketmine\network\mcpe\protocol\DataPacket;
use pocketmine\network\mcpe\protocol\InventoryTransactionPacket;
use pocketmine\network\mcpe\protocol\types\inventory\UseItemOnEntityTransactionData;
use pocketmine\Server;
use saru\horus\check\Check;
use saru\horus\session\PlayerSession;

final class KillAuraB extends Check {

    private int $lastSwingTick = 0;

    public function __construct() {
        parent::__construct("Attacking without swing their arm, common pattern on ToolBox");
    }

    public function getMaxViolations(): int {
        return 5;
    }

    public function onEvent(PlayerSession $session, Event $event) : void {}

    public function onPacket(PlayerSession $session, DataPacket $packet) : void {
        if($packet instanceof InventoryTransactionPacket) {
            if($packet->trData instanceof UseItemOnEntityTransactionData) {
                if($packet->trData->getActionType() === UseItemOnEntityTransactionData::ACTION_ATTACK) {
                    if((Server::getInstance()->getTick() - $this->lastSwingTick) > 3 && $this->lastSwingTick !== 0) $this->fail($session);
                }
            }

        } else if($packet instanceof AnimatePacket && $packet->action === AnimatePacket::ACTION_SWING_ARM) {
            $this->lastSwingTick = Server::getInstance()->getTick();
        }
    }
}