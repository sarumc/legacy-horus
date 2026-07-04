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

namespace horus\check\movement\airjump;

use horus\check\Check;
use horus\player\PlayerSession;
use pocketmine\event\Event;
use pocketmine\event\player\PlayerMoveEvent;
use pocketmine\network\mcpe\protocol\DataPacket;
use saru\core\player\CustomPlayer;

final class AirJumpA extends Check
{
	public function __construct()
	{
		parent::__construct('Detects AirJump — jumping while not on ground without climbing');
	}

	public function getMaxViolations() : int
	{
		return 5;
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
		if ($player->isOnGround()) {
			return;
		}
		if ($player->getAllowFlight()) {
			return;
		}

		$dy = $event->getTo()->y - $event->getFrom()->y;

		// In air, not climbing: Y should only decrease (gravity). Increase = air jump.
		if ($dy > 0.42 && !$player->isOnGround()) {
			$this->fail($session);
		}
	}

	public function onPacket(PlayerSession $session, DataPacket $packet) : void
	{
	}
}
