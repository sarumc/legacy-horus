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

namespace horus\player;

use horus\Horus;
use horus\player\data\ClickData;
use horus\player\data\HitData;
use pocketmine\event\Event;
use pocketmine\network\mcpe\protocol\DataPacket;
use saru\core\player\CustomPlayer;

final class PlayerSession
{
    public CustomPlayer $player;
    public array $checkViolations;

    public ClickData $clickData;
    public HitData $hitData;

    public function __construct(CustomPlayer $player)
    {
        $this->player = $player;

        $this->checkViolations = [];
        $this->clickData = new ClickData($this);
        $this->hitData = new HitData($this);
    }

    public function check($data): void
    {
        foreach (Horus::getInstance()->getCheckManager()->getChecks() as $check) {
            if ($data instanceof Event) {
                $check->onEvent($this, $data);
            }

            if ($data instanceof DataPacket) {
                $check->onPacket($this, $data);
            }
        }
    }

    public function getPlayer(): CustomPlayer
    {
        return $this->player;
    }

    public function getCheckViolations(): array
    {
        return $this->checkViolations;
    }

    public function getClickData(): ClickData
    {
        return $this->clickData;
    }

    public function getHitData(): HitData
    {
        return $this->hitData;
    }
}
