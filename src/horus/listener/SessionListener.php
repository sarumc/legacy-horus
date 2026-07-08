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

namespace horus\listener;

use horus\Horus;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerJoinEvent;
use pocketmine\event\player\PlayerPreLoginEvent;
use pocketmine\event\player\PlayerQuitEvent;
use pocketmine\utils\TextFormat;
use saru\core\database\Database;
use saru\core\player\CustomPlayer;

use function date;
use function time;
use const PHP_INT_MAX;

final class SessionListener implements Listener
{
	public function onPreLogin(PlayerPreLoginEvent $event) : void
	{
		$uuid = $event->getPlayerInfo()->getUUID()->toString();
		$provider = Database::getProvider();
		if ($provider === null) {
			return;
		}

		// Resolve UUID → internal player_id
		$players = $provider->findPlayersByUuid($uuid);
		if (empty($players)) {
			return; // First join, can't be banned
		}

		$playerId = (int) ($players[0]['id'] ?? $players[0]['player_id'] ?? 0);
		if ($playerId === 0) {
			return;
		}

		// Check bans via REST API — per-login, always fresh
		foreach ($provider->getBans($playerId) as $ban) {
			$expires = isset($ban['expiration_date'])
				? (int) (new \DateTime($ban['expiration_date']))->getTimestamp()
				: PHP_INT_MAX;

			if ($expires <= time()) {
				continue; // Expired
			}

			$expireStr = ($expires >= PHP_INT_MAX - 86400)
				? 'Permanent'
				: date('m/d/y H:i', $expires);

			$event->setKickFlag(
				PlayerPreLoginEvent::KICK_FLAG_PLUGIN,
				TextFormat::RED . "You were banned from the server!\n" .
				TextFormat::AQUA . "Reason: " . ($ban['reason'] ?? 'No reason') . "\n\n" .
				TextFormat::GRAY . "Expires: " . $expireStr
			);
			break; // One active ban is enough
		}
	}

	public function onJoin(PlayerJoinEvent $event) : void
	{
		$player = $event->getPlayer();
		if (!$player instanceof CustomPlayer) {
			return;
		}

		Horus::getInstance()->getSessionManager()->setSession($player);
		Horus::getInstance()->getLogger()->info(TextFormat::YELLOW . "Horus is watching {$player->getName()}");
	}

	public function onQuit(PlayerQuitEvent $event) : void
	{
		$player = $event->getPlayer();
		if (!$player instanceof CustomPlayer) {
			return;
		}

		Horus::getInstance()->getSessionManager()->removeSession($player);
		Horus::getInstance()->getLogger()->info(TextFormat::YELLOW . "Horus isn't watching {$player->getName()} anymore");
	}
}
