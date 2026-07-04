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

namespace horus\check;

use horus\Horus;
use horus\player\PlayerSession;
use pocketmine\event\Event;
use pocketmine\network\mcpe\protocol\DataPacket;
use pocketmine\scheduler\ClosureTask;

use function count;
use function explode;
use function get_class;

abstract class Check
{
    public function __construct(private string $description)
    {
    }

    public function getName(): string
    {
        $arr = explode("\\", get_class($this));
        return $arr[count($arr) - 1];
    }

    public function fail(PlayerSession $session, array $data = []): void
    {
        if (!isset($session->checkViolations[$this->getName()])) {
            $session->checkViolations[$this->getName()] = 0;
        }

        $session->checkViolations[$this->getName()]++;

        if ($session->checkViolations[$this->getName()] < $this->getMaxViolations()) {
            // ToDo : use core-base logger for broadcasts alerts
        } else {
            Horus::getInstance()->getScheduler()->scheduleRepeatingTask(new ClosureTask(function () use ($session): void {
                $session->player->ban(null, "cheat", "Unfair Advantage ({$this->getName()})", (new \DateTime("now"))->modify("+30 day"));
                $session->player->kick("§fYou've been banned from the network §fby §cHorus §ffor §cUnfair Advantage\n[Check] §7§l» §r{$this->getName()}\n§c[Duration] §7§l» §r30d");
            }), 5);

            // ToDo : use core-base logger for broadcasts alerts

            $session->checkViolations[$this->getName()] = 0;
            // ToDO : use core-base logger for broadcasts alerts
        }
    }

    abstract public function getMaxViolations(): int;
    abstract public function onEvent(PlayerSession $session, Event $event): void;
    abstract public function onPacket(PlayerSession $session, DataPacket $packet): void;
}
