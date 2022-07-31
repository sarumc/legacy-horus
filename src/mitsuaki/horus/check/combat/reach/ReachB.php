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

class ReachB extends Check {

    public function __construct() {
        parent::__construct("Checks if the player range attack exceeds a threshold following by sprint and some maths");
    }

    public function onEvent(Session $session, Event $event) : void {
        if(!$event instanceof EntityDamageEvent) return;
        if(!$event instanceof EntityDamageByEntityEvent) return;

        $atk = $event->getDamager();
        $vic = $event->getEntity();

        if(!$atk instanceof Player) return;
        if(!$vic instanceof Player) return;

        if($event instanceof EntityDamageByChildEntityEvent) return;
        if($atk->isCreative()) return;

        $atkL = $atk->getLocation();
        $vicL = $vic->getLocation();

        $threshold = 3.3;
        $range = hypot($atkL->getX() - $vicL->getX(), $atkL->getZ() - $vicL->getZ());

        if($range > 6.5) return;
        if(!$vic->isSprinting() || (new MathsUtils())->getDistanceBetweenAngles($atkL->getYaw(), $vicL->getYaw()) < 90.0) $threshold += 0.5;

        if($range > $threshold) $this->fail($session);
    }

    public function onPacket(Session $session, DataPacket $packet) : void {}
}