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

namespace horus\command;

use horus\command\lists\ban\BanCommand;
use horus\command\lists\ban\UnbanCommand;
use horus\command\lists\KickCommand;
use horus\command\lists\mute\MuteCommand;
use horus\command\lists\mute\UnmuteCommand;
use horus\command\lists\RankCommand;
use horus\command\lists\ReportCommand;
use horus\command\lists\WarnCommand;
use horus\Horus;
use pocketmine\permission\DefaultPermissions;
use pocketmine\permission\Permission;
use pocketmine\permission\PermissionManager;
use saru\core\player\ERank;

final class CommandLoader
{
	public static function loadCommands(Horus $plugin) : void
	{
		self::loadCommandsPermissions();

		$horus = Horus::getInstance();
		$horus->getServer()->getCommandMap()->registerAll($horus->getName(), [
			new BanCommand($plugin, "ban", "Ban a player"),
			new UnbanCommand($plugin, "unban", "Unban a player"),

			new MuteCommand($plugin, "mute", "Mute a player"),
			new UnmuteCommand($plugin, "unmute", "Unmute a player"),

			new WarnCommand($plugin, "warn", "Warn a player"),
			new KickCommand($plugin, 'kick', 'Kick a player'),
			new ReportCommand($plugin, "report", "Report a player"),

			new RankCommand($plugin, "rank", "Sets rank to a player"),
		]);
	}

	private static function loadCommandsPermissions() : void
	{
		DefaultPermissions::registerCorePermissions();
		foreach (ERank::cases() as $rank) {
			foreach ($rank->getPermissions() as $permission) {
				PermissionManager::getInstance()->addPermission(new Permission($permission));
			}
		}
	}
}
