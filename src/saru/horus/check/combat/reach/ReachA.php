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

final class ReachA extends Check {

    public function __construct() {
        parent::__construct("Checks if the player range attack exceeds a limit following by is ping etc...");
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

        if($event instanceof EntityDamageByChildEntityEvent) return;
        if($atk->isCreative()) return;

        if($atk->getPosition()->distance($vic->getPosition()) > Maths::getAllowedDistance($atk)) {
            $this->fail($session);
        }
    }

    public function onPacket(PlayerSession $session, DataPacket $packet): void {}
}