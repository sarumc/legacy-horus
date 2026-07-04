<?php

declare(strict_types=1);

namespace horus\command\lists;

use CortexPE\Commando\args\RawStringArgument;
use CortexPE\Commando\BaseCommand;
use CortexPE\Commando\exception\ArgumentOrderException;
use pocketmine\command\CommandSender;
use pocketmine\Server;
use saru\core\command\args\TargetPlayerArgument;
use saru\core\player\CustomPlayer;
use saru\core\utils\PlayerUtils;

final class WarnCommand extends BaseCommand
{
    protected function prepare(): void
    {
        try {
            $this->registerArgument(0, new TargetPlayerArgument(true));
            $this->registerArgument(1, new RawStringArgument('reason', true));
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

        $target = $args['player'] ?? null;
        if (!($target instanceof CustomPlayer)) {
            $sender->sendErrorMessage('CMD_DEFAULT_PLAYER_NOT_OFFLINE_OR_NOT_EXISTS');
            return;
        }

        if (!PlayerUtils::canApplySanction($sender, $target, 'warn')) {
            return;
        }

        $reason = (string) ($args['reason'] ?? 'No reason');
        $target->warn($sender, 'OTHER', $reason);

        $sender->sendLocalizedMessage('CMD_WARN_SUCCESS', [$target->getDisplayName(), $reason]);
    }
}
