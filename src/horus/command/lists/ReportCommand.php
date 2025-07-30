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
		var_dump($args);

		$targetName = $args[0];
		$typeRaw = $args[1];
		$reason = implode(" ", array_slice($args, 2)) ?: "No reason provided";

		if ($targetName === null || $typeRaw === null) {
			$sender->sendMessage("§cUsage: /report <player> <type> <reason>");
			return;
		}

		$reportType = EReportType::tryFrom($typeRaw);
		if ($reportType === null) {
			$sender->sendMessage("§cInvalid report type: §f$typeRaw");
			return;
		}

		$reporterId = $sender instanceof CustomPlayer ? $sender->playerId : -1;

		// Try to find the player online
		$target = Network::getOnlinePlayerByPrefix($targetName);
		if ($target instanceof CustomPlayer) {
			$target->report($target, $reportType->value, $reason);
			$sender->sendMessage("§aReport sent for §e{$target->getName()} §awith reason: §f$reason");
			return;
		}

		// Try offline fallback
		$info = Network::getOfflinePlayerInformations($targetName);
		if (empty($info)) {
			$sender->sendMessage("§cThe player §f{$targetName} §cdoesn't exist.");
			return;
		}


		Core::getInstance()->getProvider()->execute("sanction.report.apply", [
			"player_id" => $reporterId,
			"victim_id" => $info["player_id"],
			"type" => $reportType->value,
			"reason" => $reason
		]);

		$sender->sendMessage("§aOffline report submitted for §e{$targetName} §awith reason: §f$reason");

		// ToDo : Send to Discord webhook if needed
	}
}
