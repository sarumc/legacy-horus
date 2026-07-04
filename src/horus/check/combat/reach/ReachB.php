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

namespace horus\check\combat\reach;

use horus\check\Check;
use horus\player\PlayerSession;
use horus\utils\MathUtils;
use pocketmine\event\entity\EntityDamageByChildEntityEvent;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\event\Event;
use pocketmine\network\mcpe\protocol\DataPacket;
use saru\core\player\CustomPlayer;

use function hypot;

final class ReachB extends Check
{
    public function __construct()
    {
        parent::__construct("Range attack exceeds a threshold defined by movement and maths");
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

        $atkL = $atk->getLocation();
        $vicL = $vic->getLocation();

        $threshold = 3.3;
        $range = hypot($atkL->getX() - $vicL->getX(), $atkL->getZ() - $vicL->getZ());

        if ($range > 6.5) {
            return;
        }
        if (!$vic->isSprinting() || MathUtils::getDistanceBetweenAngles($atkL->getYaw(), $vicL->getYaw()) < 90.0) {
            $threshold += 0.5;
        }

        if ($range > $threshold) {
            $this->fail($session);
        }
    }

    public function onPacket(PlayerSession $session, DataPacket $packet): void
    {
    }
}
