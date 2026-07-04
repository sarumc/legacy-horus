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

namespace horus\check\combat\killaura;

use horus\check\Check;
use horus\player\PlayerSession;
use pocketmine\event\entity\EntityDamageByChildEntityEvent;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\event\Event;
use pocketmine\network\mcpe\protocol\DataPacket;
use pocketmine\Server;
use saru\core\player\CustomPlayer;

final class KillAuraA extends Check
{
    public function __construct()
    {
        parent::__construct("Attacks too many entities in the same tick (1/20 seconds)");
    }

    public function getMaxViolations(): int
    {
        return 5;
    }

    public function onEvent(PlayerSession $session, Event $event): void
    {
        if (!$event instanceof EntityDamageEvent) {
            return;
        }
        if (!$event instanceof EntityDamageByEntityEvent) {
            return;
        }

        $atk = $event->getDamager();
        $vic = $event->getEntity();

        if (!$atk instanceof CustomPlayer) {
            return;
        }
        if (!$vic instanceof CustomPlayer) {
            return;
        }

        if ($event instanceof EntityDamageByChildEntityEvent) {
            return;
        }
        if ($atk->isCreative()) {
            return;
        }

        $tick = Server::getInstance()->getTick();
        if ($session->hitData->lastAttackTick != $tick) {
            $session->hitData->lastAttackTick = $tick;
            return;
        }

        if ($session->hitData->lastEntityHit !== $vic) {
            $this->fail($session);
        }
        $session->hitData->lastEntityHit = $vic;
    }

    public function onPacket(PlayerSession $session, DataPacket $packet): void
    {
    }
}
