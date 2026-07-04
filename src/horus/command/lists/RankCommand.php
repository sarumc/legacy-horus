<?php

declare(strict_types=1);

namespace horus\command\lists;

use CortexPE\Commando\args\RawStringArgument;
use CortexPE\Commando\BaseCommand;
use CortexPE\Commando\exception\ArgumentOrderException;
use pocketmine\command\CommandSender;
use pocketmine\Server;
use saru\core\player\CustomPlayer;
use saru\core\player\ERank;

final class RankCommand extends BaseCommand
{
    protected function prepare(): void
    {
        try {
            $this->registerArgument(0, new RawStringArgument('player', true));
            $this->registerArgument(1, new RawStringArgument('rank', true));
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
        $rankStr = (string) ($args['rank'] ?? '');

        $target = Server::getInstance()->getPlayerExact($name);
        if ($target instanceof CustomPlayer) {
            $rank = ERank::tryFrom($rankStr) ?? ERank::RANK_GUEST;
            $target->setRank($rank);
            $target->sendLocalizedMessage('RANK_TITLE');
            $target->sendLocalizedMessage('RANK_CONTENT', [$rank->getDisplayName()]);
            $sender->sendLocalizedMessage('CMD_RANK_SUCCESS', [$target->getDisplayName(), $rank->getDisplayName()]);
        }
    }
}
