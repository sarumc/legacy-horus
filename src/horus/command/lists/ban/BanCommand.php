<?php

declare(strict_types=1);

namespace horus\command\lists\ban;

use CortexPE\Commando\args\RawStringArgument;
use CortexPE\Commando\BaseCommand;
use horus\utils\TimeUtils;
use pocketmine\command\CommandSender;
use pocketmine\console\ConsoleCommandSender;
use pocketmine\permission\DefaultPermissions;
use saru\core\Core;
use saru\core\database\models\ban\EBanType;
use saru\core\database\QueryManager;
use saru\core\network\Network;
use saru\core\player\CustomPlayer;
use saru\core\utils\gamedata\CustomPermissions;
use saru\core\utils\PlayerUtils;

class BanCommand extends BaseCommand {

	protected function prepare(): void {
		$this->setPermission(CustomPermissions::BAN_COMMAND->value);
		$this->setPermission(DefaultPermissions::ROOT_CONSOLE);

		$this->registerArgument(0, new RawStringArgument("player"));
		$this->registerArgument(1, new RawStringArgument("time"));
		$this->registerArgument(2, new RawStringArgument("type"));
		$this->registerArgument(3, new RawStringArgument("reason", true));
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args): void {
		if (!$sender->hasPermission(CustomPermissions::BAN_COMMAND->value) && !$sender instanceof ConsoleCommandSender) {
			$sender->sendMessage("CMD_DEFAULT_MISSING_PERMISSION");
			return;
		}

		$targetName = $args[0];
		$timeString = $args[1];
		$banType = $args[2];
		$reason = implode(" ", array_slice($args, 3)) ?: "None";

		if ($timeString !== "-1" && !TimeUtils::isValidTimeFormat($timeString)) {
			$sender->sendMessage("ERROR Invalid time format. Example: 30d");
			return;
		}

		$expiration = $timeString === "-1" ? new \DateTime("9999-12-31 23:59:59") : TimeUtils::convertStringToDateFormat($timeString);
		$formatted = $expiration->format("Y-m-d H:i:s") === "9999-12-31 23:59:59" ? "Forever" : $expiration->format("Y-m-d H:i:s");

		$target = Network::getOnlinePlayerByPrefix($targetName);
		$playerName = $targetName;

		if ($target instanceof CustomPlayer) {
			$playerName = $target->getName();
			$target->ban($sender, $banType, $reason, $expiration)->then(
				function() use ($playerName, $banType, $formatted, $reason) {
					$this->broadcastBanMessage($playerName, "Mod", $formatted, $reason);
				}
			);
			return;
		}

		$playerInfo = Network::getOfflinePlayerInformation($targetName);
		if (empty($playerInfo)) {
			$sender->sendMessage("ERROR This player doesn't exist.");
			return;
		}

		if (!EBanType::tryFrom($banType)) {
			$sender->sendMessage("ERROR Invalid ban type: $banType");
			return;
		}

		// Permission check for offline ban
		if (!PlayerUtils::canApplySanction($sender, $targetName, "ban")) {
			$sender->sendMessage("ERROR You don't have permission to ban this player.");
			return;
		}

		Core::getInstance()->getProvider()->execute(QueryManager::get("sanction.ban.apply"), [
			"player_id" => $playerInfo["id"],
			"staff_id" => $sender instanceof CustomPlayer ? $sender->playerId : -1,
			"type" => $banType,
			"reason" => $reason,
			"expiration_date" => $expiration->format("Y-m-d H:i:s"),

		])->then(function() use ($playerName, $banType, $formatted, $reason) {
			$this->broadcastBanMessage($playerName, "Mod", $formatted, $reason);

		}, function(\Throwable $e) use ($sender) {
			$sender->sendMessage("ERROR Ban failed: " . $e->getMessage());
		});
	}

	private function broadcastBanMessage(string $bannedName, string $modName, string $duration, string $reason): void {
		foreach (Network::getOnlinePlayers() as $player) {
			if ($player instanceof CustomPlayer) {
				$player->sendMessage("BAN", [$bannedName, $modName, $duration, $reason]);
			}
		}
	}
}
