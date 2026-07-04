<?php

/*
 *      __   __  _______  ______    __   __  _______
 *     |  | |  ||       ||    _ |  |  | |  ||       |
 *     |  |_|  ||   _   ||   | ||  |  | |  ||  _____|
 *     |       ||  | |  ||   |_||_ |  |_|  || |_____
 *     |       ||  |_|  ||    __  ||       ||_____  |
 *     |   _   ||       ||   |  | ||       | _____| |
 *     |__| |__||_______||___|  |_||_______||_______|
 *
 * Project: Horus - Anticheat for PocketMine-MP
 * License: GNU Lesser General Public License v3.0 or later
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 */

declare(strict_types=1);

namespace horus\check\misc;

use horus\check\Check;
use horus\player\PlayerSession;
use horus\utils\ChatUtils;
use pocketmine\event\Event;
use pocketmine\event\player\PlayerChatEvent;
use pocketmine\network\mcpe\protocol\DataPacket;

final class ChatFilter extends Check
{
    public function __construct()
    {
        parent::__construct("Filter the chat from kids");
    }

    public function getMaxViolations(): int
    {
        return 3;
    }

    public function onEvent(PlayerSession $session, Event $event): void
    {
        if (!$event instanceof PlayerChatEvent) {
            return;
        }

        if (!ChatUtils::checkMessage($session->player, $event->getMessage())) {
            $event->cancel();
        }
    }

    public function onPacket(PlayerSession $session, DataPacket $packet): void
    {
    }
}
