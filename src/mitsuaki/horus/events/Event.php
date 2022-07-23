<?php

declare(strict_types=1);

namespace mitsuaki\horus\events;

use pocketmine\event\Event as PMEvent;

abstract class Event extends PMEvent {

    /** @var null */
    public static $handlerList = null;
}