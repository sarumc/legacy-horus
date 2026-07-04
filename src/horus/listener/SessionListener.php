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
use saru\core\database\models\ban\Ban;
use saru\core\player\CustomPlayer;

use function date;
use function time;
use const PHP_INT_MAX;

final class SessionListener implements Listener
{
	/** @var array<string, array{reason: string, expires: int}> uuid → ban info */
	private static array $banCache = [];
	private static bool $cacheLoaded = false;

	public static function refreshBanCache() : void
	{
		$provider = Database::getProvider();
		if ($provider === null) {
			return;
		}

		self::$banCache = [];
		$page = 0;
		do {
			$bans = $provider->executeSelect('sanction.ban.resume', [
				'player_id' => 0,
				'limit' => 200,
				'offset' => $page * 200,
			]);
			foreach ($bans as $raw) {
				if (!isset($raw['uuid'])) {
					continue;
				}
				$expires = isset($raw['expiration_date'])
					? (int) (new \DateTime($raw['expiration_date']))->getTimestamp()
					: PHP_INT_MAX;
				if ($expires <= time()) {
					continue;
				}
				self::$banCache[$raw['uuid']] = [
					'reason' => $raw['reason'] ?? 'No reason',
					'expires' => $expires,
				];
			}
			$page++;
		} while (!empty($bans));

		self::$cacheLoaded = true;
	}

	public function onPreLogin(PlayerPreLoginEvent $event) : void
	{
		$uuid = $event->getPlayerInfo()->getUUID()->toString();

		if (!self::$cacheLoaded) {
			self::refreshBanCache();
		}

		if (isset(self::$banCache[$uuid])) {
			$ban = self::$banCache[$uuid];
			if ($ban['expires'] <= time()) {
				unset(self::$banCache[$uuid]);
				return;
			}
			$expireStr = ($ban['expires'] >= PHP_INT_MAX - 86400)
				? 'Permanent'
				: date('m/d/y H:i', $ban['expires']);

			$event->setKickFlag(
				PlayerPreLoginEvent::KICK_FLAG_PLUGIN,
				TextFormat::RED . "You were banned from the server!\n" .
				TextFormat::AQUA . "Reason: " . $ban['reason'] . "\n\n" .
				TextFormat::GRAY . "Expires: " . $expireStr
			);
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
