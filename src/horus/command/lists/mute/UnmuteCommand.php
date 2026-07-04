<?php

declare(strict_types=1);

namespace horus\command\lists\mute;

use CortexPE\Commando\args\RawStringArgument;
use CortexPE\Commando\BaseCommand;
use CortexPE\Commando\exception\ArgumentOrderException;
use pocketmine\command\CommandSender;
use pocketmine\Server;
use saru\core\database\Database;
use saru\core\player\CustomPlayer;

final class UnmuteCommand extends BaseCommand
{
    protected function prepare(): void
    {
        try {
            $this->registerArgument(0, new RawStringArgument('player', true));
        } catch (ArgumentOrderException $e) {
            Server::getInstance()->getLogger()->error($e->getMessage());
        }
    }

    public function onRun(CommandSender $sender, string $aliasUsed, array $args): void
    {
        if (!$sender instanceof CustomPlayer) {
            return;
        }
        if (!$sender->getRank()->isStaff()) {
            $sender->sendErrorMessage('CMD_DEFAULT_MISSING_PERMISSION');
            return;
        }

        $name = (string) ($args['player'] ?? '');
        if ($name === '') {
            return;
        }

        $provider = Database::getProvider();
        if ($provider === null) {
            return;
        }

        $rows = $provider->executeSelect('player.offline', ['name' => $name]);
        if (empty($rows)) {
            $sender->sendErrorMessage('CMD_DEFAULT_PLAYER_NOT_OFFLINE_OR_NOT_EXISTS');
            return;
        }

        $playerId = (int) ($rows[0]['player_id'] ?? 0);
        $provider->executeChange('sanction.mute.remove', ['player_id' => $playerId]);
        $sender->sendLocalizedMessage('CMD_UNMUTE_SUCCESS', [$name]);
    }
}
