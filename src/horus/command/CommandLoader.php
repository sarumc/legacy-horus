<?php

declare(strict_types=1);

namespace horus\command;

use CortexPE\Commando\PacketHooker;
use horus\command\lists\mute\MuteCommand;
use horus\command\lists\ReportCommand;
use horus\command\lists\ban\UnbanCommand;
use horus\command\lists\mute\UnmuteCommand;
use horus\command\lists\WarnCommand;
use horus\command\lists\RankCommand;
use horus\command\lists\ban\BanCommand;
use horus\Horus;
use pocketmine\permission\DefaultPermissions;
use pocketmine\permission\Permission;
use pocketmine\permission\PermissionManager;
use saru\core\command\CommandListener;
use saru\core\Core;
use saru\core\player\ERank;

final class CommandLoader {

    public static function loadCommands(Horus $plugin) : void {
		self::hookPacketsAndEvents($plugin);
		self::loadCommandsPermissions();

		$horus = Horus::getInstance();
        $horus->getServer()->getCommandMap()->registerAll($horus->getName(), [
			new BanCommand($plugin, "ban", "Ban a player"),
			new UnbanCommand($plugin, "unban", "Unban a player"),

			new MuteCommand($plugin, "mute", "Mute a player"),
			new UnmuteCommand($plugin, "unmute", "Unmute a player"),

			new WarnCommand($plugin, "warn", "Warn a player"),
			new ReportCommand($plugin, "report", "Report a player"),

			new RankCommand($plugin, "rank", "Sets rank to a player"),
        ]);
    }

	private static function hookPacketsAndEvents(Horus $plugin) : void {
		if(!PacketHooker::isRegistered()) PacketHooker::register($plugin);
	}

	private static function loadCommandsPermissions() : void {
		DefaultPermissions::registerCorePermissions();
		foreach(ERank::cases() as $rank) {
			foreach($rank->getPermissions() as $permission) {
				PermissionManager::getInstance()->addPermission(new Permission($permission));
			}
		}
	}
}