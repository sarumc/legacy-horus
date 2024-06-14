<?php

declare(strict_types = 1);

namespace saru\horus\listener;

use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerChatEvent;
use pocketmine\event\server\DataPacketReceiveEvent;
use saru\core\player\SPlayer;
use saru\horus\Horus;

class PlayerListener implements Listener {

    public function onDamage(EntityDamageEvent $event) : void {
        $this->handleEvent($event->getEntity(), $event);
    }

    public function onChat(PlayerChatEvent $event) : void {
        $this->handleEvent($event->getPlayer(), $event);
    }

    public function onReceive(DataPacketReceiveEvent $event) : void {
        $this->handleEvent($event->getOrigin()->getPlayer(), $event->getPacket());
    }

    private function handleEvent($player, $event) : void {
        if (!$player instanceof SPlayer) return;

        $session = Horus::getInstance()->getSessionManager()->getSession($player);
        if (is_null($session)) return;

        if (Horus::getInstance()->hasGoodTps() && $player->getNetworkSession()->getPing() <= 150) {
            $session->check($event);
        }
    }
}
