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

namespace horus\check\combat\scaffold;

use horus\check\Check;
use horus\player\PlayerSession;
use pocketmine\event\Event;
use pocketmine\event\player\PlayerMoveEvent;
use pocketmine\network\mcpe\protocol\DataPacket;
use saru\core\player\CustomPlayer;

use function microtime;

final class ScaffoldA extends Check
{
	private int $blockPlaces = 0;
	private float $windowStart = 0.0;

	public function __construct()
	{
		parent::__construct('Detects Scaffold — placing blocks too fast while moving at edges');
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

		$from = $event->getFrom();
		$to = $event->getTo();

		$isOnEdge = false;
		$world = $to->getWorld();
		$x = $to->getFloorX();
		$z = $to->getFloorZ();
		for ($dx = -1; $dx <= 1; $dx++) {
			for ($dz = -1; $dz <= 1; $dz++) {
				if ($dx === 0 && $dz === 0) {
					continue;
				}
				if (!$world->getBlockAt($x + $dx, $to->getFloorY() - 1, $z + $dz)->isSolid()) {
					$isOnEdge = true;
					break 2;
				}
			}
		}

		$now = microtime(true);
		if ($now - $this->windowStart > 0.5) {
			$this->windowStart = $now;
			$this->blockPlaces = 0;
		}

		// Scaffold = high CPS while moving on edges
		if ($isOnEdge && (($to->x - $from->x) ** 2 + ($to->z - $from->z) ** 2) > 0.01) {
			$this->blockPlaces++;
			if ($this->blockPlaces > 6) {
				$this->fail($session);
			}
		}
	}

	public function onPacket(PlayerSession $session, DataPacket $packet) : void
	{
	}
}
