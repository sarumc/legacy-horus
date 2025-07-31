<?php

declare(strict_types=1);

namespace horus\command\lists;

use CortexPE\Commando\args\RawStringArgument;
use CortexPE\Commando\args\TargetPlayerArgument;
use CortexPE\Commando\BaseCommand;
use pocketmine\console\ConsoleCommandSender;
use saru\core\command\args\RankArgument;
use saru\core\event\lists\ScoreboardUpdateEvent;
use pocketmine\command\CommandSender;
use saru\core\Core;
use saru\core\network\Network;
use saru\core\player\CustomPlayer;
use saru\core\player\ERank;

class RankCommand extends BaseCommand {

	protected function prepare() : void {
		$this->setPermission("rank.command");

		$this->registerArgument(0, new TargetPlayerArgument());
		$this->registerArgument(1, new RawStringArgument("rank"));
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args) : void {
		if (!$sender->hasPermission("rank.command")) {
			$sender->sendMessage("CMD_DEFAULT_MISSING_PERMISSION");
			return;
		}

		$targetName = $args["player"];
		$rankInput = strtolower($args["rank"]);

		$rankMap = [
			"guest" => ERank::RANK_GUEST,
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
			$target->sendToastNotification("Bonne nouvelle ou mauvaise nouvelle ?", "Tu as reçu un nouveau rank ;)");
			return;
		}

		$playerInfo = Network::getOfflinePlayerInformations($targetName);
		if (empty($playerInfo)) {
			$sender->sendMessage("ERROR: This player doesn't exist.");
			return;
		}

		if ($playerInfo["role"] === ($rank?->getDisplayName())) {
			$sender->sendMessage("INFO: Player already has this rank.");
			return;
		}

		Core::getInstance()->getProvider()->execute("player.role.update", [
			"role" => $rank?->getDisplayName(),
			"player_id" => $playerInfo["player_id"],
		]);

		// ToDo : Discord webhook
		$sender->sendMessage("SUCCESS: Updated rank for {$targetName}.");
	}
}
