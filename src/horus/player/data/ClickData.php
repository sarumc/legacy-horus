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

namespace horus\player\data;

use horus\player\PlayerData;

use function array_filter;
use function array_unshift;
use function count;
use function microtime;

final class ClickData extends PlayerData
{
    public int $cps = 0;
    public array $clicks = [];

    public function &getClicks(): array
    {
        return $this->clicks; // Reference return
    }

    public function getCps(): int
    {
        return $this->cps;
    }

    public function addCps(): void
    {
        $time = microtime(true);
        array_unshift($this->clicks, );

        $this->cps = count(array_filter($this->clicks, function (float $t) use ($time): bool {
            return ($time - $t) <= 1;
        }));
    }
}
