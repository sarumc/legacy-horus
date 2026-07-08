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

namespace horus\command\lists\mute;

use CortexPE\Commando\args\RawStringArgument;
use CortexPE\Commando\BaseCommand;
use CortexPE\Commando\exception\ArgumentOrderException;
use pocketmine\command\CommandSender;
use pocketmine\permission\DefaultPermissions;
use pocketmine\Server;
use saru\core\database\Database;
use saru\core\player\CustomPlayer;

final class UnmuteCommand extends BaseCommand
{
	protected function prepare() : void
	{
		try {
			$this->registerArgument(0, new RawStringArgument('player', true));
		} catch (ArgumentOrderException $e) {
			Server::getInstance()->getLogger()->error($e->getMessage());
		}
			$this->setPermission(DefaultPermissions::ROOT_USER);
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args) : void
	{
		if (!$sender instanceof CustomPlayer) {
			return;
		}
		if (!$sender->getRank()->isStaff()) {
			$sender->sendErrorMessage('CMD_DEFAULT_MISSING_PERMISSION');
			return;
		}

		$name = (string) ($args['player'] ?? '');
		if ($name === '') {
			return;
		}

		$provider = Database::getProvider();
		if ($provider === null) {
			return;
		}

		$rows = $provider->findPlayersByName($name);
		if (empty($rows)) {
			$sender->sendErrorMessage('CMD_DEFAULT_PLAYER_NOT_OFFLINE_OR_NOT_EXISTS');
			return;
		}

		$playerId = (int) ($rows[0]['id'] ?? $rows[0]['player_id'] ?? 0);
		$provider->removeMute($playerId);
		$sender->sendLocalizedMessage('CMD_UNMUTE_SUCCESS', [$name]);
	}
}
