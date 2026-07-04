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

namespace horus\check\movement\speed;

use horus\check\Check;
use horus\player\PlayerSession;
use pocketmine\event\Event;
use pocketmine\event\player\PlayerMoveEvent;
use pocketmine\network\mcpe\protocol\DataPacket;
use saru\core\player\CustomPlayer;

use function sqrt;

final class SpeedA extends Check
{
	public function __construct()
	{
		parent::__construct('Detects horizontal movement exceeding vanilla limits');
	}

	public function getMaxViolations() : int
	{
		return 10;
	}

	public function onEvent(PlayerSession $session, Event $event) : void
	{
		if (!$event instanceof PlayerMoveEvent) {
			return;
		}
		$player = $session->getPlayer();
		if (!$player instanceof CustomPlayer) {
			return;
		}
		if ($player->isCreative() || $player->isSpectator()) {
			return;
		}
		if ($player->getAllowFlight()) {
			return;
		}

		$from = $event->getFrom();
		$to = $event->getTo();
		$dx = $to->x - $from->x;
		$dz = $to->z - $from->z;
		$dist = sqrt($dx * $dx + $dz * $dz);

		// Vanilla max ~0.7 blocks/tick sprinting, ~0.58 walking
		$maxSpeed = $player->isSprinting() ? 0.75 : 0.62;
		$pingBonus = $player->getNetworkSession()->getPing() * 0.0015;
		$threshold = $maxSpeed + $pingBonus;

		if ($dist > $threshold) {
			$this->fail($session);
		}
	}

	public function onPacket(PlayerSession $session, DataPacket $packet) : void
	{
	}
}
