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

namespace horus\check\movement\timer;

use horus\check\Check;
use horus\player\PlayerSession;
use pocketmine\event\Event;
use pocketmine\network\mcpe\protocol\DataPacket;
use pocketmine\network\mcpe\protocol\PlayerAuthInputPacket;

use function microtime;

final class TimerA extends Check
{
	private float $lastTick = 0.0;

	public function __construct()
	{
		parent::__construct('Detects game-speed manipulation via tick-rate analysis');
	}

	public function getMaxViolations() : int
	{
		return 6;
	}

	public function onEvent(PlayerSession $session, Event $event) : void
	{
	}

	public function onPacket(PlayerSession $session, DataPacket $packet) : void
	{
		if (!$packet instanceof PlayerAuthInputPacket) {
			return;
		}

		$now = microtime(true);
		if ($this->lastTick === 0.0) {
			$this->lastTick = $now;
			return;
		}

		$delta = $now - $this->lastTick;
		$this->lastTick = $now;

		// Normal tick interval is ~0.05s (20 TPS). Timer cheat sends packets faster.
		if ($delta < 0.025) {
			$this->fail($session);
		}
	}
}
