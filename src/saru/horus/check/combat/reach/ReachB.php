<?php

declare(strict_types = 1);

namespace saru\horus\check\combat\reach;

use pocketmine\event\entity\EntityDamageByChildEntityEvent;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\event\Event;
use pocketmine\network\mcpe\protocol\DataPacket;
use saru\core\player\SPlayer;
use saru\horus\check\Check;
use saru\horus\session\PlayerSession;
use saru\horus\utils\Maths;

final class ReachB extends Check {

    public function __construct() {
        parent::__construct("Checks if the player range attack exceeds a threshold following by sprint and some maths");
    }

    public function getMaxViolations(): int {
        return 5;
    }

    public function onEvent(PlayerSession $session, Event $event): void {
        if(!$event instanceof EntityDamageEvent) return;
        if(!$event instanceof EntityDamageByEntityEvent) return;

        $atk = $event->getDamager();
        $vic = $event->getEntity();

        if(!$atk instanceof SPlayer) return;
        if(!$vic instanceof SPlayer) return;

        if($event instanceof EntityDamageByChildEntityEvent) return;
        if($atk->isCreative()) return;

        $atkL = $atk->getLocation();
        $vicL = $vic->getLocation();

        $threshold = 3.3;
        $range = hypot($atkL->getX() - $vicL->getX(), $atkL->getZ() - $vicL->getZ());

        if($range > 6.5) return;
        if(!$vic->isSprinting() || Maths::getDistanceBetweenAngles($atkL->getYaw(), $vicL->getYaw()) < 90.0) $threshold += 0.5;

        if($range > $threshold) $this->fail($session);
    }

    public function onPacket(PlayerSession $session, DataPacket $packet): void {}
}