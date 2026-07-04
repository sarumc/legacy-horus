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

namespace horus\check\movement\nofall;

use horus\check\Check;
use horus\player\PlayerSession;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\event\Event;
use pocketmine\network\mcpe\protocol\DataPacket;
use pocketmine\network\mcpe\protocol\PlayerAuthInputPacket;
use saru\core\player\CustomPlayer;

final class NoFallA extends Check
{
	private int $groundTick = 0;

	public function __construct()
	{
		parent::__construct('Detects NoFall — player avoids fall damage by faking ground state');
	}

	public function getMaxViolations() : int
	{
		return 5;
	}

	public function onEvent(PlayerSession $session, Event $event) : void
	{
		if (!$event instanceof EntityDamageEvent) {
			return;
		}
		if ($event->getCause() !== EntityDamageEvent::CAUSE_FALL) {
			return;
		}

		$player = $session->getPlayer();
		if (!$player instanceof CustomPlayer) {
			return;
		}

		// On ground but taking fall damage — packets lie about ground state
		if ($player->isOnGround()) {
			$this->fail($session);
		}
	}

	public function onPacket(PlayerSession $session, DataPacket $packet) : void
	{
		if (!$packet instanceof PlayerAuthInputPacket) {
			return;
		}

		$player = $session->getPlayer();
		if (!$player instanceof CustomPlayer) {
			return;
		}

		$onGround = ($packet->getInputFlags() & (1 << 0)) !== 0;
		if (!$onGround && $player->isOnGround()) {
			if (++$this->groundTick >= 10) {
				$this->fail($session);
				$this->groundTick = 0;
			}
		} else {
			$this->groundTick = 0;
		}
	}
}
