<?php

declare(strict_types=1);

namespace horus\command\lists\mute;

use CortexPE\Commando\args\RawStringArgument;
use CortexPE\Commando\BaseCommand;
use pocketmine\command\CommandSender;
use pocketmine\console\ConsoleCommandSender;
use pocketmine\permission\DefaultPermissions;
use saru\core\Core;
use saru\core\database\QueryManager;
use saru\core\network\Network;
use saru\core\player\CustomPlayer;
use saru\core\utils\gamedata\CustomPermissions;
use saru\core\utils\PlayerUtils;

class UnmuteCommand extends BaseCommand {

	protected function prepare(): void {
		$this->setPermission(CustomPermissions::MUTE_COMMAND->value);
		$this->setPermission(DefaultPermissions::ROOT_CONSOLE);

		$this->registerArgument(0, new RawStringArgument("player"));
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args): void {
		if (!$sender->hasPermission(CustomPermissions::MUTE_COMMAND->value) && !$sender instanceof ConsoleCommandSender) {
			$sender->sendMessage("CMD_DEFAULT_MISSING_PERMISSION");
			return;
		}

		$targetName = $args[0];
		$target = Network::getOnlinePlayerByPrefix($targetName);

		// Technically, if he has the CustomPlayer instance, he is online.
		if ($target instanceof CustomPlayer || $target->isOnline()) {
			$target->unmute();
		} else {
			$playerInfo = Network::getOfflinePlayerInformation($targetName);
			if (empty($playerInfo)) {
				$sender->sendMessage("ERROR" . "This player doesn't exist.");
				return;
			}

			// If he can mute, he can unmute
			if (!PlayerUtils::canApplySanction($sender, $target, "mute")) {
				return;
			}

			Core::getInstance()->getProvider()->execute(QueryManager::get("sanction.mute.remove"), [
				"player_id" => $playerInfo["id"]
			]);
		}

		// ToDo : Discord webhook
	}
}
