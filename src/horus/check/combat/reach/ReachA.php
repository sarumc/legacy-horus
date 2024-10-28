<?php

declare(strict_types = 1);

namespace horus\check\combat\reach;

use horus\check\Check;
use horus\session\PlayerSession;
use horus\utils\MathUtils;
use pocketmine\event\entity\EntityDamageByChildEntityEvent;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\event\Event;
use pocketmine\network\mcpe\protocol\DataPacket;
use pocketmine\player\Player;

final class ReachA extends Check {

    public function __construct() {
        parent::__construct("Range attack exceeds a limit defined by ping and position calculation");
    }

    public function getMaxViolations(): int {
        return 5;
    }

    public function onEvent(PlayerSession $session, Event $event): void {
        if(!$event instanceof EntityDamageEvent) return;
        if(!$event instanceof EntityDamageByEntityEvent) return;

        $atk = $event->getDamager();
        $vic = $event->getEntity();

        if(!$atk instanceof Player) return;

        if($event instanceof EntityDamageByChildEntityEvent) return;
        if($atk->isCreative()) return;

        // using pmmp's distance() function here
        if($atk->getPosition()->distance($vic->getPosition()) > MathUtils::getAllowedDistance($atk)) {
            $this->fail($session);
        }
    }

    public function onPacket(PlayerSession $session, DataPacket $packet): void {}
}