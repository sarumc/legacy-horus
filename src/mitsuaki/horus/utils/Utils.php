<?php

declare(strict_types=1);

namespace mitsuaki\horus\utils;

use mitsuaki\horus\Horus;
use pocketmine\Server;
use pocketmine\utils\Config;


class Utils {

    public function getServer() : Server {
        return Server::getInstance();
    }

    public function getHorus() : Horus {
        return Horus::getInstance();
    }

    public function getConfig() : Config {
        return $this->getHorus()->getConfig();
    }

}