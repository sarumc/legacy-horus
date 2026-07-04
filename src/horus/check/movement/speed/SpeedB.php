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

use function abs;
use function atan2;

final class SpeedB extends Check
{
	private float $lastDelta = 0.0;

	public function __construct()
	{
		parent::__construct('Detects strafe/omnisprint — instant direction changes at high speed');
	}

	public function getMaxViolations() : int
	{
		return 7;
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

		$from = $event->getFrom();
		$to = $event->getTo();
		$dx = $to->x - $from->x;
		$dz = $to->z - $from->z;

		$currentAngle = atan2($dz, $dx);
		$delta = abs($currentAngle - $this->lastDelta);
		$this->lastDelta = $currentAngle;

		// Impossible strafe: >90° direction change in one tick at speed
		if ($delta > 1.57 && ($dx * $dx + $dz * $dz) > 0.1) { // pi/2 rad
			$this->fail($session);
		}
	}

	public function onPacket(PlayerSession $session, DataPacket $packet) : void
	{
	}
}
