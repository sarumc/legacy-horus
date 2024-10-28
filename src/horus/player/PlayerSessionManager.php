<?php

declare(strict_types = 1);

namespace horus\session;

use horus\Horus;
use pocketmine\player\Player;

final class PlayerSessionManager {

    private Horus $plugin;
    private array $sessions = [];

    public function __construct(Horus $plugin) {
        $this->plugin = $plugin;
    }

    /**
     * Retrieves a PlayerSession object by a given player.
     *
     * @param Player $player The given player object.
     * @return PlayerSession|null The PlayerSession that corresponding to the given player.
     */
    public function getSession(Player $player) : ?PlayerSession {
        return $this->sessions[spl_object_hash($player)] ?? null;
    }

    /**
     * Retrieves a PlayerSession object by a given player name.
     *
     * @param string $name The given player name.
     * @return PlayerSession|null The PlayerSession that corresponds to the given player name.
     */
    public function getSessionByName(string $name) : ?PlayerSession {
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
     * @param Player $player The given player object.
     * @return void NOOP
     */
    public function setSession(Player $player) : void {
        $playerHash = spl_object_hash($player);

        if (isset($this->sessions[$playerHash])) {
            $this->plugin->getLogger()->warning("Overwriting player for {$player->getName()}, this might cause unexpected behaviour.");
        }

        $this->sessions[$playerHash] = new PlayerSession($player);
    }

    /**
     * Delete the unique PlayerSession of a given player.
     *
     * @param Player $player The given player object.
     * @return void NOOP
     */
    public function removeSession(Player $player) : void {
        $playerHash = spl_object_hash($player);

        if (isset($this->sessions[$playerHash])) {
            unset($this->sessions[$playerHash]);
        } else {
            $this->plugin->getLogger()->warning("Trying to remove a non-existing player for {$player->getName()}");
        }
    }
}
