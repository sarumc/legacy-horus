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

use CortexPE\Commando\args\IntegerArgument;
use CortexPE\Commando\args\RawStringArgument;
use CortexPE\Commando\BaseCommand;
use CortexPE\Commando\exception\ArgumentOrderException;
use pocketmine\command\CommandSender;
use pocketmine\permission\DefaultPermissions;
use pocketmine\Server;
use saru\core\command\args\TargetPlayerArgument;
use saru\core\player\CustomPlayer;
use saru\core\utils\PlayerUtils;

final class MuteCommand extends BaseCommand
{
	protected function prepare() : void
	{
		try {
			$this->registerArgument(0, new TargetPlayerArgument(true));
			$this->registerArgument(1, new IntegerArgument('minutes', true));
			$this->registerArgument(2, new RawStringArgument('reason', true));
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

		$target = $args['player'] ?? null;
		if (!($target instanceof CustomPlayer)) {
			$sender->sendErrorMessage('CMD_DEFAULT_PLAYER_NOT_OFFLINE_OR_NOT_EXISTS');
			return;
		}

		if (!PlayerUtils::canApplySanction($sender, $target, 'mute')) {
			return;
		}

		$minutes = (int) ($args['minutes'] ?? 60);
		$reason = (string) ($args['reason'] ?? 'No reason');

		$expiration = new \DateTime();
		$expiration->modify("+{$minutes} minutes");

		$target->mute($sender, 'DISRESPECTFUL BEHAVIOR', $reason, $expiration);

		$sender->sendLocalizedMessage('CMD_MUTE_SUCCESS', [$target->getDisplayName(), (string) $minutes, $reason]);
	}
}
