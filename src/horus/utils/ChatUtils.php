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

namespace horus\utils;

use horus\Horus;
use pocketmine\player\Player;
use function count;
use function explode;
use function in_array;
use function preg_match_all;
use function str_contains;
use function str_replace;
use function strlen;
use function strtolower;
use function time;

final class Chat {
	private static array $cooldown = [];

	public static array $list = [
		"fdp", "niquer", "fils de pute", "fils de putte", "pute", "putte",
		"sale chien", "sombre sac", "gros sac", "connard", "connar",
		"konnard", "konnar", "connasse", "connase", "enculé", "enculer",
		"vas te faire enculé", "vas te faire enculer", "va te faire enculé",
		"va te faire enculer", "grognasse", "pd", "sale pd", "ta mère",
		"tas mère", "t'as mère", "t'a mère", "t as mère", "t a mère",
		"ton père", "con", "conne", "sale con", "sale conne", "abruti",
		"abrutie", "idiot", "idio", "idiots", "débiles ", "debiles",
		"débile", "debile", "grognasse", "salope"
	];

	/**
	 * Check if a message contains any forbidden words
	 */
	public static function contains(string $string, array $contains) : bool {
		$lowercaseString = strtolower($string);
		return in_array($lowercaseString, $contains, true);
	}

	/**
	 * Check player message for various rules
	 */
	public static function checkMessage(Player $player, string $message) : bool {
		$name = $player->getName();
		$message = str_replace(" ", "", $message);

		if (!$player->getServer()->isOp($name) && !$player->hasPermission("bypass.chat")) {
			if (self::contains($message, self::$list)) {
				$player->sendMessage(Horus::PREFIX . "Please be courteous in your messages");
				return false;
			}

			if (isset(self::$cooldown[$name]) && self::$cooldown[$name] > time()) {
				$player->sendMessage(Horus::PREFIX . "Please don't write so quickly, in order to avoid spam a 3 seconds cooldown is in place. To reduce this cooldown you can buy a rank");
				return false;
			}

			$messageLength = strlen($message);
			if ($messageLength > 3 && (self::countUppercaseChars($message) / $messageLength) >= 0.75) {
				$player->sendMessage(Horus::PREFIX . "You cannot send a message with 75% capitals");
				return false;
			}

			if (self::isURL($message)) {
				$player->sendMessage(Horus::PREFIX . "Don't send link here please");
				return false;
			}
		}

		try {
			self::$cooldown[$name] = time() + 3;
		} catch (\Exception $exception) {
			return false;
		}

		return true;
	}

	/**
	 * Count UpperCase in a string
	 */
	public static function countUppercaseChars(string $string) : int
	{
		preg_match_all("/[A-Z]/", $string, $matches);
		return count($matches[0]);
	}

	/**
	 * Detect if a string is a URL
	 */
	public static function isURL(string $link) : bool
	{
		foreach (["http://", "www.", "https://", ".gg", "discord.gg/"] as $needle) {
			if (str_contains($link, $needle)) {
				$link = str_replace(["http://", "www.", "https://", ".gg", "discord.gg/"], "", $link);
				$domain = explode(".", explode("/", $link)[0]);
				if (count($domain) <= 3 && count($domain) > 0) {
					return true;
				}
				break;
			}
		}
		return false;
	}
}
