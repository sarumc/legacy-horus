<?php

declare(strict_types=1);

namespace horus\command\lists;

use CortexPE\Commando\args\RawStringArgument;
use CortexPE\Commando\BaseCommand;
use pocketmine\command\CommandSender;
use pocketmine\permission\DefaultPermissions;
use saru\core\Core;
use saru\core\database\models\report\EReportType;
use saru\core\database\QueryManager;
use saru\core\network\Network;
use saru\core\player\CustomPlayer;

class ReportCommand extends BaseCommand {

	protected function prepare(): void {
		$this->setPermission(DefaultPermissions::ROOT_USER);

		$this->registerArgument(0, new RawStringArgument("player"));
		$this->registerArgument(1, new RawStringArgument("type"));
		$this->registerArgument(2, new RawStringArgument("reason", true));
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args): void {
		$targetName = $args[0];
		$reportType = $args[1];
		$reason = implode(" ", array_slice($args, 2)) ?: "None";

		$target = Network::getOnlinePlayerByPrefix($targetName);

		// Technically, if he has the CustomPlayer instance, he is online.
		if ($target instanceof CustomPlayer || $target->isOnline()) {
			$target->report($target, $reportType, $reason);
		} else {
			$playerInfo = Network::getOfflinePlayerInformations($targetName);
			if (empty($playerInfo)) {
				$sender->sendMessage("ERROR" . "This player doesn't exist.");
				return;
			}

			if (!EReportType::tryFrom($reportType)) {
				throw new \InvalidArgumentException("Invalid report type: $reportType");
			}

			Core::getInstance()->getProvider()->execute(QueryManager::get("sanction.report.apply"), [
				"player_id" => $sender instanceof CustomPlayer ? $sender->playerId : -1,
				"victim_id" => $playerInfo["player_id"],
				"type" => $reportType,
				"reason" => $reason
			]);
		}

		// ToDo : Discord webhook
	}
}
