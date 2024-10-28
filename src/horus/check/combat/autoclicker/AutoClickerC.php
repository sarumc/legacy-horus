<?php

declare(strict_types=1);

namespace horus\check\combat\autoclicker;

use horus\check\Check;
use horus\session\PlayerSession;
use pocketmine\event\Event;
use pocketmine\network\mcpe\protocol\DataPacket;
use pocketmine\network\mcpe\protocol\InventoryTransactionPacket;
use pocketmine\network\mcpe\protocol\LevelSoundEventPacket;
use pocketmine\network\mcpe\protocol\types\inventory\UseItemOnEntityTransactionData;
use pocketmine\network\mcpe\protocol\types\LevelSoundEvent;

class AutoClickerC extends Check {

    private int $lastCps = 0;

    public function __construct() {
        parent::__construct("Detects sudden CPS spikes");
    }

    public function getMaxViolations(): int {
        return 5;
    }

    public function onEvent(PlayerSession $session, Event $event) : void {}

    public function onPacket(PlayerSession $session, DataPacket $packet) : void {
        if($packet instanceof InventoryTransactionPacket) {
            if ($packet->trData instanceof UseItemOnEntityTransactionData) {
                if ($packet->trData->getActionType() === UseItemOnEntityTransactionData::ACTION_ATTACK) {
                    $this->checkSpike($session);
                }
            }
        } else if (($packet instanceof LevelSoundEventPacket && $packet->sound === LevelSoundEvent::ATTACK_NODAMAGE)) {
            $this->checkSpike($session);
        }
    }

    private function checkSpike(PlayerSession $session): void {
        $session->clickData->addCps();
        if ($this->lastCps > 0 && ($session->clickData->getCps() - $this->lastCps) > 10) {
            $this->fail($session);
        }
        $this->lastCps = $session->clickData->getCps();
    }
}
