<?php

declare(strict_types=1);

namespace mitsuaki\horus\session;

use mitsuaki\horus\Horus;
use pocketmine\player\Player;

class SessionManager {

    private Horus $plugin;
    private array $sessions = [];

    public function __construct(Horus $plugin) {
        $this->plugin = $plugin;
    }

    public function getSession(Player $player) : ?Session {
        if(isset($this->sessions[spl_object_hash($player)])) {
            return $this->sessions[spl_object_hash($player)];
        }

        return null;
    }

    public function openSession(Player $player) : void {
        if(isset($this->sessions[spl_object_hash($player)])) {
            $this->plugin->getLogger()->warning("Overwriting session for {$player->getName()}, this might cause unexpected behaviour");
        }

        $this->sessions[spl_object_hash($player)] = new Session($player);
    }

    public function closeSession(Player $player) : void {
        if(isset($this->sessions[spl_object_hash($player)])) {
            unset($this->sessions[spl_object_hash($player)]);

        } else {
            $this->plugin->getLogger()->warning("Trying to remove a not existing session for {$player->getName()}");
        }
    }
}