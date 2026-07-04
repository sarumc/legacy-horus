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

namespace horus\listener;

use horus\Horus;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerChatEvent;
use pocketmine\event\server\DataPacketReceiveEvent;
use saru\core\player\CustomPlayer;

use function is_null;

class PlayerListener implements Listener
{
    public function onDamage(EntityDamageEvent $event): void
    {
        $this->handleEvent($event->getEntity(), $event);
    }

    public function onChat(PlayerChatEvent $event): void
    {
        $this->handleEvent($event->getPlayer(), $event);
    }

    public function onReceive(DataPacketReceiveEvent $event): void
    {
        $this->handleEvent($event->getOrigin()->getPlayer(), $event->getPacket());
    }

    private function handleEvent($player, $event): void
    {
        if (!$player instanceof CustomPlayer) {
            return;
        }

        $session = Horus::getInstance()->getSessionManager()->getSession($player);
        if (is_null($session)) {
            return;
        }

        if (Horus::getInstance()->hasGoodTps() && $player->getNetworkSession()->getPing() <= 150) {
            $session->check($event);
        }
    }
}
