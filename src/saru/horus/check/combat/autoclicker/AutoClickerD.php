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

class AutoClickerD extends Check {

    private int $lastCps = 0;
    private int $lastCpsTime = 0;

    public function __construct() {
        parent::__construct("Detects inhumanly fast CPS recovery");
    }

    public function getMaxViolations(): int {
        return 5;
    }

    public function onEvent(PlayerSession $session, Event $event) : void {}

    public function onPacket(PlayerSession $session, DataPacket $packet) : void {
        if($packet instanceof InventoryTransactionPacket) {
            if ($packet->trData instanceof UseItemOnEntityTransactionData) {
                if ($packet->trData->getActionType() === UseItemOnEntityTransactionData::ACTION_ATTACK) {
                    $this->checkRecovery($session);
                }
            }
        } else if (($packet instanceof LevelSoundEventPacket && $packet->sound === LevelSoundEvent::ATTACK_NODAMAGE)) {
            $this->checkRecovery($session);
        }
    }

    private function checkRecovery(PlayerSession $session): void {
        $currentTime = time();
        $session->clickData->addCps();

        if ($this->lastCps > 0 && ($session->clickData->getCps() > 15) && ($currentTime - $this->lastCpsTime) < 3) {
            $this->fail($session);
        }

        $this->lastCps = $session->clickData->getCps();
        $this->lastCpsTime = $currentTime;
    }
}
