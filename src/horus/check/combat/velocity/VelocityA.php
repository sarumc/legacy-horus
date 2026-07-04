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

namespace horus\check\combat\velocity;

use horus\check\Check;
use horus\player\PlayerSession;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\Event;
use pocketmine\network\mcpe\protocol\DataPacket;
use pocketmine\network\mcpe\protocol\PlayerAuthInputPacket;
use saru\core\player\CustomPlayer;

use function abs;
use function sqrt;

final class VelocityA extends Check
{
	private float $expectedKnockbackX = 0.0;
	private float $expectedKnockbackZ = 0.0;
	private int $ticksRemaining = 0;

	public function __construct()
	{
		parent::__construct('Detects AntiKnockback — reducing or nullifying damage-caused velocity');
	}

	public function getMaxViolations() : int
	{
		return 8;
	}

	public function onEvent(PlayerSession $session, Event $event) : void
	{
		if (!$event instanceof EntityDamageByEntityEvent) {
			return;
		}
		$vic = $event->getEntity();
		if (!$vic instanceof CustomPlayer) {
			return;
		}
		$atk = $event->getDamager();
		if (!$atk instanceof CustomPlayer) {
			return;
		}

		$dx = $vic->getPosition()->x - $atk->getPosition()->x;
		$dz = $vic->getPosition()->z - $atk->getPosition()->z;
		$dist = sqrt($dx * $dx + $dz * $dz);
		if ($dist < 0.01) {
			return;
		}

		$kb = 0.4 / $dist;
		$this->expectedKnockbackX = $dx * $kb;
		$this->expectedKnockbackZ = $dz * $kb;
		$this->ticksRemaining = 5;
	}

	public function onPacket(PlayerSession $session, DataPacket $packet) : void
	{
		if ($this->ticksRemaining <= 0) {
			return;
		}

		if ($packet instanceof PlayerAuthInputPacket) {
			$pos = $packet->getPosition();
			$player = $session->getPlayer();
			if (!$player instanceof CustomPlayer) {
				return;
			}

			$dx = $pos->getX() - $player->getPosition()->x;
			$dz = $pos->getZ() - $player->getPosition()->z;

			if ($this->ticksRemaining === 5 && (abs($dx) < 0.001 && abs($dz) < 0.001) && (abs($this->expectedKnockbackX) > 0.05 || abs($this->expectedKnockbackZ) > 0.05)) {
				$this->fail($session);
			}
			$this->ticksRemaining--;
		}
	}
}
