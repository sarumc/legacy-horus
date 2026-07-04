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

namespace horus\check\packet\badpackets;

use horus\check\Check;
use horus\player\PlayerSession;
use pocketmine\event\Event;
use pocketmine\network\mcpe\protocol\DataPacket;
use pocketmine\network\mcpe\protocol\MovePlayerPacket;
use pocketmine\network\mcpe\protocol\PlayerAuthInputPacket;

use function microtime;

final class BadPacketsB extends Check
{
	private int $authCount = 0;
	private float $windowStart = 0.0;

	public function __construct()
	{
		parent::__construct('Detects packet spam — too many auth/move packets per tick window');
	}

	public function getMaxViolations() : int
	{
		return 5;
	}

	public function onEvent(PlayerSession $session, Event $event) : void
	{
	}

	public function onPacket(PlayerSession $session, DataPacket $packet) : void
	{
		if (!$packet instanceof PlayerAuthInputPacket && !$packet instanceof MovePlayerPacket) {
			return;
		}

		$now = microtime(true);
		if ($now - $this->windowStart > 0.05) {
			$this->windowStart = $now;
			$this->authCount = 0;
		}

		if (++$this->authCount > 4) {
			$this->fail($session);
		}
	}
}
