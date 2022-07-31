<?php

declare(strict_types=1);

namespace mitsuaki\horus\check\combat\reach;

use mitsuaki\horus\check\Check;
use mitsuaki\horus\session\Session;
use mitsuaki\horus\utils\MathsUtils;
use pocketmine\event\entity\EntityDamageByChildEntityEvent;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\event\Event;
use pocketmine\network\mcpe\protocol\DataPacket;
use pocketmine\player\Player;

class ReachA extends Check {

    public function __construct() {
        parent::__construct("Checks if the player range attack exceeds a limit following by is ping etc...");
    }

    public function getMaxViolations() : int {
        return 3;
    }

    public function checkEvent(Session $session, Event $event) : void {
        if(!$event instanceof EntityDamageEvent) return;
        if(!$event instanceof EntityDamageByEntityEvent) return;

        $atk = $event->getDamager();
        $vic = $event->getEntity();

        if(!$atk instanceof Player) return;

        if($event instanceof EntityDamageByChildEntityEvent) return;
        if($atk->isCreative()) return;

        if($atk->getPosition()->distance($vic->getPosition()) > (new MathsUtils())->getAllowedDistance($atk)) {
            $this->fail($session);
        }
    }

    public function checkClientPacket(Session $session, DataPacket $packet) : void {}
    public function checkServerPacket(Session $session, DataPacket $packet) : void {}
}