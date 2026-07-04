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
use saru\core\player\CustomPlayer;

use function spl_object_hash;

final class PlayerSessionManager
{
    private Horus $plugin;
    private array $sessions = [];

    public function __construct(Horus $plugin)
    {
        $this->plugin = $plugin;
    }

    /**
     * Retrieves a PlayerSession object by a given player.
     *
     * @param CustomPlayer $player The given player object.
     * @return PlayerSession|null The PlayerSession that corresponding to the given player.
     */
    public function getSession(CustomPlayer $player): ?PlayerSession
    {
        return $this->sessions[spl_object_hash($player)] ?? null;
    }

    /**
     * Retrieves a PlayerSession object by a given player name.
     *
     * @param string $name The given player name.
     * @return PlayerSession|null The PlayerSession that corresponds to the given player name.
     */
    public function getSessionByName(string $name): ?PlayerSession
    {
        foreach ($this->sessions as $session) {
            if ($session->getPlayer()->getName() === $name) {
                return $session;
            }
        }
        return null;
    }

    /**
     * Create a unique PlayerSession object for a given player.
     *
     * @param CustomPlayer $player The given player object.
     * @return void NOOP
     */
    public function setSession(CustomPlayer $player): void
    {
        $playerHash = spl_object_hash($player);

        if (isset($this->sessions[$playerHash])) {
            $this->plugin->getLogger()->warning("Overwriting player for {$player->getName()}, this might cause unexpected behaviour.");
        }

        $this->sessions[$playerHash] = new PlayerSession($player);
    }

    /**
     * Delete the unique PlayerSession of a given player.
     *
     * @param CustomPlayer $player The given player object.
     * @return void NOOP
     */
    public function removeSession(CustomPlayer $player): void
    {
        $playerHash = spl_object_hash($player);

        if (isset($this->sessions[$playerHash])) {
            unset($this->sessions[$playerHash]);
        } else {
            $this->plugin->getLogger()->warning("Trying to remove a non-existing player for {$player->getName()}");
        }
    }
}
