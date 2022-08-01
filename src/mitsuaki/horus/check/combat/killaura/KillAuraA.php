<?php

declare(strict_types=1);

namespace mitsuaki\horus\check\combat\killaura;

use mitsuaki\horus\check\Check;
use mitsuaki\horus\session\Session;
use pocketmine\event\entity\EntityDamageByChildEntityEvent;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\event\Event;
use pocketmine\network\mcpe\protocol\DataPacket;
use pocketmine\player\Player;

class KillAuraA extends Check {

    public function __construct() {
        parent::__construct("Check if player attacks aura is suspicious...");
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

        $tick = $this->getServer()->getTick();
        if($session->lastAttackTick != $tick) {
            $session->lastAttackTick = $tick;
            return;
        }

        if($session->lastEntityHit !== $vic) $this->fail($session);
        $session->lastEntityHit = $vic;
    }

    public function onPacket(Session $session, DataPacket $packet) : void {}
}