<?php

declare(strict_types=1);

namespace horus\command\lists;

use CortexPE\Commando\args\RawStringArgument;
use CortexPE\Commando\BaseCommand;
use hoku\core\events\misc\ScoreboardUpdateEvent;
use pocketmine\command\CommandSender;
use pocketmine\console\ConsoleCommandSender;
use pocketmine\permission\DefaultPermissions;
use saru\core\Core;
use saru\core\database\QueryManager;
use saru\core\network\Network;
use saru\core\player\CustomPlayer;
use saru\core\player\ERank;

class RankCommand extends BaseCommand {

	protected function prepare() : void {
		$this->setPermission("rank.command");
		$this->setPermission(DefaultPermissions::ROOT_CONSOLE);

		$this->registerArgument(0, new RawStringArgument("target"));
		$this->registerArgument(1, new RawStringArgument("rank"));
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args) : void {
		if (!$sender->hasPermission("rank.command") && !$sender instanceof ConsoleCommandSender) {
			$sender->sendMessage("CMD_DEFAULT_MISSING_PERMISSION");
			return;
		}

		$targetName = $args[0] ?? 'Player1';
		$rankInput = strtolower($args[1]) ?? strtolower("Admin");

		$rankMap = [
			"guest" => null,
			"booster" => ERank::RANK_BOOSTER,
			"partner" => ERank::RANK_PARTNER,
			"vip" => ERank::RANK_VIP,
			"mvp" => ERank::RANK_MVP,
			"monkey" => ERank::RANK_MONKEY,
			"helper" => ERank::RANK_HELPER,
			"mod" => ERank::RANK_MODERATOR,
			"team" => ERank::RANK_TEAM,
			"admin" => ERank::RANK_ADMIN,
		];

		if (!array_key_exists($rankInput, $rankMap)) {
			$sender->sendMessage("ERROR: Invalid rank provided.");
			return;
		}

		$rank = $rankMap[$rankInput];
		$target = Network::getOnlinePlayerByPrefix($targetName);

		if ($target instanceof CustomPlayer && $target->isOnline()) {
			$target->setRank($rank);
			(new ScoreboardUpdateEvent($target))->call();
			$target->sendToastNotification("Bonne nouvelle ou mauvaise nouvelle ?", "Tu as reçu un nouveau rank ;)");
			return;
		}

		$playerInfo = Network::getOfflinePlayerInformations($targetName);
		if (empty($playerInfo)) {
			$sender->sendMessage("ERROR: This player doesn't exist.");
			return;
		}

		if ($playerInfo["role"] === ($rank?->getDisplayName() ?? "guest")) {
			$sender->sendMessage("INFO: Player already has this rank.");
			return;
		}

		Core::getInstance()->getProvider()->execute(QueryManager::get("player.role.update"), [
			"role" => $rank?->getDisplayName() ?? "guest",
			"player_id" => $playerInfo["player_id"],
		]);

		// ToDo : Discord webhook
		$sender->sendMessage("SUCCESS: Updated rank for {$targetName}.");
	}
}
