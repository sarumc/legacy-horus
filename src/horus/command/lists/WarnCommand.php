<?php

declare(strict_types=1);

namespace horus\command\lists;

use CortexPE\Commando\args\RawStringArgument;
use CortexPE\Commando\BaseCommand;
use pocketmine\command\CommandSender;
use pocketmine\console\ConsoleCommandSender;
use pocketmine\permission\DefaultPermissions;
use saru\core\Core;
use saru\core\database\models\warn\EWarnType;
use saru\core\database\QueryManager;
use saru\core\network\Network;
use saru\core\player\CustomPlayer;
use saru\core\utils\gamedata\CustomPermissions;
use saru\core\utils\PlayerUtils;

class WarnCommand extends BaseCommand {

	protected function prepare(): void {
		$this->setPermission(CustomPermissions::WARN_COMMAND->value);
		$this->setPermission(DefaultPermissions::ROOT_CONSOLE);

		$this->registerArgument(0, new RawStringArgument("player"));
		$this->registerArgument(1, new RawStringArgument("type"));
		$this->registerArgument(2, new RawStringArgument("reason", true));
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args): void {
		if (!$sender->hasPermission(CustomPermissions::WARN_COMMAND->value) && !$sender instanceof ConsoleCommandSender) {
			$sender->sendMessage("CMD_DEFAULT_MISSING_PERMISSION");
			return;
		}

		$targetName = $args[0];
		$warnType = $args[1];
		$reason = implode(" ", array_slice($args, 2)) ?: "None";

		$target = Network::getOnlinePlayerByPrefix($targetName);

		// Technically, if he has the CustomPlayer instance, he is online.
		if ($target instanceof CustomPlayer || $target->isOnline()) {
			$target->warn($target, $warnType, $reason);
		} else {
			$playerInfo = Network::getOfflinePlayerInformation($targetName);
			if (empty($playerInfo)) {
				$sender->sendMessage("ERROR" . "This player doesn't exist.");
				return;
			}

			if (!EWarnType::tryFrom($warnType)) {
				throw new \InvalidArgumentException("Invalid warn type: $warnType");
			}

			if (!PlayerUtils::canApplySanction($sender, $target, "warn")) {
				return;
			}

			Core::getInstance()->getProvider()->execute(QueryManager::get("sanction.warn.apply"), [
				"player_id" => $playerInfo["player_id"],
				"staff_id" => $sender instanceof CustomPlayer ? $sender->playerId : -1,
				"type" => $warnType,
				"reason" => $reason
			]);
		}

		// ToDo : Discord webhook
	}
}
