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

class AutoClickerE extends Check {

    public function __construct() {
        parent::__construct("Clicks are too stable to be human produced");
    }

    public function getMaxViolations(): int {
        return 5;
    }

    public function onEvent(PlayerSession $session, Event $event) : void {}

    public function onPacket(PlayerSession $session, DataPacket $packet) : void {
        if($packet instanceof InventoryTransactionPacket) {
            if ($packet->trData instanceof UseItemOnEntityTransactionData) {
                if ($packet->trData->getActionType() === UseItemOnEntityTransactionData::ACTION_ATTACK) {
                    $this->checkStability($session);
                }
            }
        } else if (($packet instanceof LevelSoundEventPacket && $packet->sound === LevelSoundEvent::ATTACK_NODAMAGE)) {
            $this->checkStability($session);
        }
    }

    private function checkStability(PlayerSession $session): void {
        $session->addCps();
        $session->clicks[] = $session->cps;

        if (count($session->clicks) > 10) {
            array_shift($session->clicks);
        }

        if (count($session->clicks) == 10) {
            $mean = array_sum($session->clicks) / 10;
            $variance = array_sum(array_map(fn($cps) => pow($cps - $mean, 2), $session->clicks)) / 10;

            if ($variance < 2) {
                $this->fail($session);
            }
        }
    }
}
