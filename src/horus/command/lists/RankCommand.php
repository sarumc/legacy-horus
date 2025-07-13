<?php

declare(strict_types=1);

namespace hoku\core\commands\lists\staff;

use CortexPE\Commando\args\RawStringArgument;
use CortexPE\Commando\BaseCommand;
use hoku\core\events\misc\ScoreboardUpdateEvent;
use pocketmine\command\CommandSender;
use pocketmine\console\ConsoleCommandSender;
use saru\core\command\args\TargetEnumArgument;
use saru\core\network\Network;
use saru\core\player\CustomPlayer;
use saru\core\player\ERank;

class RankCommand extends BaseCommand {

	protected function prepare() : void {
		$this->setPermission("rank.command");

		$this->registerArgument(0, new TargetEnumArgument("target", true));
		$this->registerArgument(1, new RawStringArgument("rank"));
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args) : void {
		if ($this->testPermission($sender, "rank.command") || $sender instanceof ConsoleCommandSender) {
			if (isset($args[0]) && isset($args[1]) || $this->hasRequiredArguments()) {
				$target = Network::getOnlinePlayerByPrefix($args[0] ?? "");
				if ($target instanceof CustomPlayer || $target->isOnline()) {
					$rank = match (strtolower($args[1])) {
						"guest" => null,
						"booster" => ERank::RANK_BOOSTER,
						"partner" => ERank::RANK_PARTNER,
						"vip" =>     ERank::RANK_VIP,
						"mvp" =>     ERank::RANK_MVP,
						"monkey" =>  ERank::RANK_MONKEY,
						"helper" =>  ERank::RANK_HELPER,
						"mod" =>     ERank::RANK_MODERATOR,
						"team" =>    ERank::RANK_TEAM,
						"admin" =>   ERank::RANK_ADMIN,
					};

					$target->setRank($rank);
					(new ScoreboardUpdateEvent($target))->call();
					$target->sendToastNotification("Bonne nouvelle ou mauvaise nouvelle ?", "Tu as reçu un nouveau rank ;)");

				} else {
					$sender->sendMessage("CMD_DEFAULT_PLAYER_NOT_OFFLINE_OR_NOT_EXISTS");
				}
			} else {
				$sender->sendMessage("ERROR" . $this->usageMessage);
			}
		} else {
			$sender->sendMessage("CMD_DEFAULT_MISSING_PERMISSION");
		}
	}
}