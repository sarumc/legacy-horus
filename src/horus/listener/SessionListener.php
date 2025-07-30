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

declare(strict_types = 1);

namespace horus\listener;

use horus\Horus;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerJoinEvent;
use pocketmine\event\player\PlayerPreLoginEvent;
use pocketmine\event\player\PlayerQuitEvent;
use pocketmine\utils\TextFormat;
use saru\core\Core;
use saru\core\database\models\ban\Ban;
use saru\core\player\CustomPlayer;
use function is_null;
use function str_replace;

class SessionListener implements Listener {

	public function onPreLogin(PlayerPreLoginEvent $event) : void {
		$playerInfo = $event->getPlayerInfo();

		$provider = Core::getInstance()->getProvider();
		$rows = $provider->executeSelect("player.select.id", [
			"uuid" => $playerInfo->getUUID()->toString()
		]);

		if (!empty($rows)) {
			$playerId = (string)$rows[0]["player_id"];
		} else {
			// Player don't exist in the database he cant be banned
			return;
		}

		$rows = $provider->executeSelect("sanction.ban.resume", [
			"player_id" => $playerId
		]);

		if (empty($rows)) return;

		$ban = Ban::fromArray($rows[0]);
		$event->setKickFlag(
			PlayerPreLoginEvent::KICK_FLAG_PLUGIN,
			TextFormat::RED . "You were banned from the server ! \n" .
			TextFormat::AQUA . "Reason: {$ban->getReason()} \n\n" .
			"Expires:" . is_null($ban->getExpirationDate()) != null ? $ban->getExpirationDate()->format("m/d/y h:i A T") : "Never"
		);
	}

	public function onJoin(PlayerJoinEvent $event) : void {
		$player = $event->getPlayer();
		if (!$player instanceof CustomPlayer) return;

		Horus::getInstance()->getSessionManager()->setSession($player);
		Horus::getInstance()->getLogger()->info(TextFormat::YELLOW . "Horus is watching {$player->getName()}");
	}

	public function onQuit(PlayerQuitEvent $event) : void {
		$player = $event->getPlayer();
		if (!$player instanceof CustomPlayer) return;

		Horus::getInstance()->getSessionManager()->removeSession($player);
		Horus::getInstance()->getLogger()->info(TextFormat::YELLOW . "Horus isn't watching {$player->getName()} anymore");
	}
}
