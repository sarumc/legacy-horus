<?php

declare(strict_types=1);

namespace mitsuaki\horus\session;

use mitsuaki\horus\events\session\SessionCloseEvent;
use mitsuaki\horus\events\session\SessionOpenEvent;
use mitsuaki\horus\Horus;
use pocketmine\player\Player;

class SessionManager {

    private Horus $plugin;
    private array $sessions = [];

    public function __construct(Horus $plugin) {
        $this->plugin = $plugin;
    }

    public function getSession(Player $player) : ?Session {
        if(isset($this->sessions[$name = $player->getName()])) {
            return $this->sessions[$name];
        }

        return null;
    }

    public function openSession(Player $player) : void {
        if(isset($this->sessions[$name = $player->getName()])) {
            $this->plugin->getLogger()->warning("Overwriting session for $name, this might cause unexpected behaviour");
        }

        $this->sessions[$name] = new Session($player);
        (new SessionOpenEvent())->call();
    }

    public function closeSession(Player $player) : void {
        if(isset($this->sessions[$name = $player->getName()])) {
            unset($this->sessions[$name]);
            (new SessionCloseEvent())->call();

        } else {
            $this->plugin->getLogger()->warning("Trying to remove a not existing session for $name");
        }
    }
}