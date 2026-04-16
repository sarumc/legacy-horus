<?php

declare(strict_types=1);

namespace horus\command\lists\mute;

use CortexPE\Commando\args\RawStringArgument;
use CortexPE\Commando\BaseCommand;
use horus\utils\TimeUtils;
use pocketmine\command\CommandSender;
use pocketmine\console\ConsoleCommandSender;
use pocketmine\permission\DefaultPermissions;
use saru\core\Core;
use saru\core\database\models\mute\EMuteType;
use saru\core\database\QueryManager;
use saru\core\network\Network;
use saru\core\player\CustomPlayer;
use saru\core\utils\gamedata\CustomPermissions;
use saru\core\utils\PlayerUtils;

class MuteCommand extends BaseCommand {

	protected function prepare(): void {
		$this->setPermission(CustomPermissions::MUTE_COMMAND->value);
		$this->setPermission(DefaultPermissions::ROOT_CONSOLE);

		$this->registerArgument(0, new RawStringArgument("player"));
		$this->registerArgument(1, new RawStringArgument("time"));
		$this->registerArgument(2, new RawStringArgument("type"));
		$this->registerArgument(3, new RawStringArgument("reason", true));
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args): void {
		if (!$sender->hasPermission(CustomPermissions::MUTE_COMMAND->value) && !$sender instanceof ConsoleCommandSender) {
			$sender->sendMessage("CMD_DEFAULT_MISSING_PERMISSION");
			return;
		}

		$targetName = $args[0];
		$timeString = $args[1];
		$muteType = $args[2];
		$reason = implode(" ", array_slice($args, 3)) ?: "None";

		if ($timeString !== "-1" && !TimeUtils::isValidTimeFormat($timeString)) {
			$sender->sendMessage("ERROR" . "Invalid time format. Example: 30d");
			return;
		}

		$expiration = $timeString === "-1" ? null : TimeUtils::convertStringToDateFormat($timeString);
		$formatted = $expiration?->format("Y-m-d H:i:s") ?? "Forever";

		$target = Network::getOnlinePlayerByPrefix($targetName);
		$playerName = $targetName;

		// Technically, if he has the CustomPlayer instance, he is online.
		if ($target instanceof CustomPlayer || $target->isOnline()) {
			$playerName = $target->getName();
			$target->mute($sender, $muteType, $reason, $expiration);
		} else {
			$playerInfo = Network::getOfflinePlayerInformation($targetName);
			if (empty($playerInfo)) {
				$sender->sendMessage("ERROR" . "This player doesn't exist.");
				return;
			}

			if (!EMuteType::tryFrom($muteType)) {
				throw new \InvalidArgumentException("Invalid mute type: $muteType");
			}

			if (!PlayerUtils::canApplySanction($sender, $target, "mute")) {
				return;
			}

			Core::getInstance()->getProvider()->execute(QueryManager::get("sanction.mute.apply"), [
				"player_id" => $playerInfo["id"],
				"staff_id" => $sender instanceof CustomPlayer ? $sender->playerId : -1,
				"type" => $muteType,
				"reason" => $reason,
				"expiration_date" => $expiration?->format("Y-m-d H:i:s"),
			]);
		}

		$this->broadcastMuteMessage($playerName, $muteType, $formatted, $reason);
	}

	private function broadcastMuteMessage(string $bannedName, string $modName, string $duration, string $reason): void {
		foreach (Network::getOnlinePlayers() as $player) {
			if ($player instanceof CustomPlayer) {
				$player->sendMessage("MUTE", [$bannedName, $modName, $duration, $reason]);
			}
		}
	}
}
