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

namespace horus\check\movement\noclip;

use horus\check\Check;
use horus\player\PlayerSession;
use pocketmine\block\BlockTypeIds;
use pocketmine\event\Event;
use pocketmine\event\player\PlayerMoveEvent;
use pocketmine\network\mcpe\protocol\DataPacket;
use pocketmine\world\format\Chunk;
use saru\core\player\CustomPlayer;

final class NoClipA extends Check
{
	private int $tickCounter = 0;

	public function __construct()
	{
		parent::__construct('Detects phasing through solid blocks');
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

		// Throttle: check every 4th move event per player
		if (++$this->tickCounter % 4 !== 0) {
			return;
		}

		$player = $session->getPlayer();
		if (!$player instanceof CustomPlayer) {
			return;
		}
		if ($player->isCreative() || $player->isSpectator()) {
			return;
		}

		$to = $event->getTo();
		$world = $to->getWorld();
		$x = $to->getFloorX();
		$y = $to->getFloorY();
		$z = $to->getFloorZ();

		if (!$world->isChunkLoaded($x >> Chunk::COORD_BIT_SIZE, $z >> Chunk::COORD_BIT_SIZE)) {
			return;
		}

		$block = $world->getBlockAt($x, $y, $z);
		if ($block->isSolid() && $block->getTypeId() !== BlockTypeIds::COBWEB) {
			$this->fail($session);
		}
		$blockAbove = $world->getBlockAt($x, (int) ($y + 1.8), $z);
		if ($blockAbove->isSolid()) {
			$this->fail($session);
		}
	}

	public function onPacket(PlayerSession $session, DataPacket $packet) : void
	{
	}
}
