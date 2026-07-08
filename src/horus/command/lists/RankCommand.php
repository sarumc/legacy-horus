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

namespace horus\command\lists;

use CortexPE\Commando\args\RawStringArgument;
use CortexPE\Commando\BaseCommand;
use CortexPE\Commando\exception\ArgumentOrderException;
use pocketmine\command\CommandSender;
use pocketmine\permission\DefaultPermissions;
use pocketmine\Server;
use saru\core\player\CustomPlayer;
use saru\core\player\ERank;

final class RankCommand extends BaseCommand
{
	protected function prepare() : void
	{
		try {
			$this->registerArgument(0, new RawStringArgument('player', true));
			$this->registerArgument(1, new RawStringArgument('rank', true));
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
		$rankStr = (string) ($args['rank'] ?? '');

		$target = Server::getInstance()->getPlayerExact($name);
		if ($target instanceof CustomPlayer) {
			$rank = ERank::tryFrom($rankStr) ?? ERank::RANK_GUEST;
			$target->setRank($rank);
			$target->sendLocalizedMessage('RANK_TITLE');
			$target->sendLocalizedMessage('RANK_CONTENT', [$rank->getDisplayName()]);
			$sender->sendLocalizedMessage('CMD_RANK_SUCCESS', [$target->getDisplayName(), $rank->getDisplayName()]);
		}
	}
}
