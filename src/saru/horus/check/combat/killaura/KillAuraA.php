<?php

declare(strict_types=1);

namespace saru\horus\check\combat\killaura;

use pocketmine\event\entity\EntityDamageByChildEntityEvent;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\event\Event;
use pocketmine\network\mcpe\protocol\DataPacket;
use pocketmine\player\Player;
use pocketmine\Server;
use saru\horus\check\Check;
use saru\horus\session\PlayerSession;

final class KillAuraA extends Check {

    public function __construct() {
        parent::__construct("Attacks too many entities in the same tick (1/20 seconds)");
    }

    public function getMaxViolations(): int {
        return 5;
    }

    public function onEvent(PlayerSession $session, Event $event) : void {
        if(!$event instanceof EntityDamageEvent) return;
        if(!$event instanceof EntityDamageByEntityEvent) return;

        $atk = $event->getDamager();
        $vic = $event->getEntity();

        if(!$atk instanceof Player) return;
        if(!$vic instanceof Player) return;

        if($event instanceof EntityDamageByChildEntityEvent) return;
        if($atk->isCreative()) return;

        $tick = Server::getInstance()->getTick();
        if($session->lastAttackTick != $tick) {
            $session->lastAttackTick = $tick;
            return;
        }

        if($session->lastEntityHit !== $vic) $this->fail($session);
        $session->lastEntityHit = $vic;
    }

    public function onPacket(PlayerSession $session, DataPacket $packet) : void {}
}