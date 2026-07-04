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

namespace horus\check\world\nuker;

use horus\check\Check;
use horus\player\PlayerSession;
use pocketmine\event\block\BlockBreakEvent;
use pocketmine\event\Event;
use pocketmine\network\mcpe\protocol\DataPacket;
use saru\core\player\CustomPlayer;
use function microtime;

final class NukerA extends Check
{
	private int $breaks = 0;
	private int $tickCounter = 0;
	private float $windowStart = 0.0;

	public function __construct()
	{
		parent::__construct('Detects Nuker — breaking blocks too fast');
	}

	public function getMaxViolations() : int
	{
		return 5;
	}

	public function onEvent(PlayerSession $session, Event $event) : void
	{
		if (!$event instanceof BlockBreakEvent) {
			return;
		}

		// Throttle: only sample every 2nd break event
		if (++$this->tickCounter % 2 !== 0) {
			return;
		}

		$player = $session->getPlayer();
		if (!$player instanceof CustomPlayer) {
			return;
		}
		if ($player->isCreative() || $player->isSpectator()) {
			return;
		}

		$now = microtime(true);
		if ($now - $this->windowStart > 1.0) {
			$this->windowStart = $now;
			$this->breaks = 0;
		}

		$this->breaks++;

		if ($this->breaks > 8) {
			$this->fail($session);
			$event->cancel();
		}
	}

	public function onPacket(PlayerSession $session, DataPacket $packet) : void
	{
	}
}
