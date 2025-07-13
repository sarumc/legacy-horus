<?php

declare(strict_types=1);

namespace horus\command;

use CortexPE\Commando\PacketHooker;
use hoku\core\commands\lists\staff\ban\BanCommand;
use hoku\core\commands\lists\staff\RankCommand;
use horus\Horus;
use pocketmine\permission\DefaultPermissions;
use pocketmine\permission\Permission;
use pocketmine\permission\PermissionManager;
use saru\core\Core;
use saru\core\player\ERank;

final class CommandLoader {

    public static function loadCommands(Horus $plugin) : void {
        self::hookPacketsAndEvents($plugin);

        self::loadCommandsPermissions();
        $plugin->getServer()->getCommandMap()->registerAll($plugin->getName(), [
			// new BanCommand('ban', 'Ban a player','/ban <player> (time) [reason]'),

			new RankCommand("rank", "Sets rank to a player", "/rank <player> (rankName)"),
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