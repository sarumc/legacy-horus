<?php

/*
 *      __   __  _______  ______    __   __  _______
 *     |  | |  ||       ||    _ |  |  | |  ||       |
 *     |  |_|  ||   _   ||   | ||  |  | |  ||  _____|
 *     |       ||  | |  ||   |_||_ |  |_|  || |_____
 *     |       ||  |_|  ||    __  ||       ||_____  |
 *     |   _   ||       ||   |  | ||       | _____| |
 *     |__| |__||_______||___|  |_||_______||_______|
 *
 * Project: Horus - Anticheat for PocketMine-MP
 * License: GNU Lesser General Public License v3.0 or later
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 */

declare(strict_types=1);

namespace horus\check\combat\autoclicker;

use horus\check\Check;
use horus\player\PlayerSession;
use pocketmine\event\Event;
use pocketmine\network\mcpe\protocol\DataPacket;
use pocketmine\network\mcpe\protocol\InventoryTransactionPacket;
use pocketmine\network\mcpe\protocol\LevelSoundEventPacket;
use pocketmine\network\mcpe\protocol\types\inventory\UseItemOnEntityTransactionData;
use pocketmine\network\mcpe\protocol\types\LevelSoundEvent;

use function array_map;
use function array_shift;
use function array_sum;
use function count;
use function pow;

class AutoClickerE extends Check
{
    public function __construct()
    {
        parent::__construct("Clicks are too stable to be human produced");
    }

    public function getMaxViolations(): int
    {
        return 5;
    }

    public function onEvent(PlayerSession $session, Event $event): void
    {
    }

    public function onPacket(PlayerSession $session, DataPacket $packet): void
    {
        if ($packet instanceof InventoryTransactionPacket) {
            if ($packet->trData instanceof UseItemOnEntityTransactionData) {
                if ($packet->trData->getActionType() === UseItemOnEntityTransactionData::ACTION_ATTACK) {
                    $this->checkStability($session);
                }
            }
        } elseif (($packet instanceof LevelSoundEventPacket && $packet->sound === LevelSoundEvent::ATTACK_NODAMAGE)) {
            $this->checkStability($session);
        }
    }

    private function checkStability(PlayerSession $session): void
    {
        $session->clickData->addCps();
        $session->clickData->getClicks()[] = $session->clickData->cps;

        if (count($session->clickData->getClicks()) > 10) {
            array_shift($session->clickData->getClicks());
        }

        if (count($session->clickData->getClicks()) == 10) {
            $mean = array_sum($session->clickData->getClicks()) / 10;
            $variance = array_sum(array_map(fn ($cps) => pow($cps - $mean, 2), $session->clickData->getClicks())) / 10;

            if ($variance < 2) {
                $this->fail($session);
            }
        }
    }
}
