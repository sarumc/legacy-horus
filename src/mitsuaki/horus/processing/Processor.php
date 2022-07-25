<?php

declare(strict_types=1);

namespace mitsuaki\horus\processing;

use pocketmine\event\Event;

abstract class Processor {

    public abstract function process(Event $event) : void;
}