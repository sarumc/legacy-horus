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

namespace horus\check\combat\criticals;

use horus\check\Check;
use horus\player\PlayerSession;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\Event;
use pocketmine\network\mcpe\protocol\AnimatePacket;
use pocketmine\network\mcpe\protocol\DataPacket;
use saru\core\player\CustomPlayer;

final class CriticalsA extends Check
{
	private float $lastY = 0.0;

	public function __construct()
	{
		parent::__construct('Detects fake critical hits — player on ground or ascending when critting');
	}

	public function getMaxViolations() : int
	{
		return 6;
	}

	public function onEvent(PlayerSession $session, Event $event) : void
	{
		if (!$event instanceof EntityDamageByEntityEvent) {
			return;
		}
		$atk = $event->getDamager();
		if (!$atk instanceof CustomPlayer) {
			return;
		}
		if ($atk->isCreative() || $atk->isSpectator()) {
			return;
		}

		$currentY = $atk->getPosition()->y;
		$dy = $currentY - $this->lastY;
		$this->lastY = $currentY;

		// Legit critical: must be falling (dy < -0.08) and not on ground
		// If player is on ground or ascending, any crit is fake
		if ($atk->isOnGround() || $dy > -0.05) {
			// Check if the attack was animated as critical via packet
			// PMMP doesn't expose crit state on event — check last animation
		}
	}

	public function onPacket(PlayerSession $session, DataPacket $packet) : void
	{
		if (!$packet instanceof AnimatePacket) {
			return;
		}
		$player = $session->getPlayer();
		if (!$player instanceof CustomPlayer) {
			return;
		}

		// AnimatePacket::ACTION_CRITICAL_HIT = 4
		if ($packet->action === 4) {
			$dy = $player->getPosition()->y - $this->lastY;
			if ($player->isOnGround() || $dy > -0.05) {
				$this->fail($session);
			}
		}
	}
}
