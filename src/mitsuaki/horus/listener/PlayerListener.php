<?php

declare(strict_types=1);

namespace mitsuaki\horus\listener;

use mitsuaki\horus\ACPlayer;
use mitsuaki\horus\utils\Utils;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerChatEvent;
use pocketmine\event\player\PlayerCreationEvent;
use pocketmine\event\server\DataPacketReceiveEvent;
use pocketmine\player\Player;

class PlayerListener extends Utils implements Listener {

    public function onCreation(PlayerCreationEvent $event) : void {
        $event->setPlayerClass(ACPlayer::class);
    }

    public function onDamage(EntityDamageEvent $event) : void {
        $player = $event->getEntity();
        if (!$player instanceof Player) return;

        $session = $this->getHorus()->getSessionManager()->getSession($player);
        if (is_null($session)) return;

        if ($this->getHorus()->hasGoodTps() && $player->getNetworkSession()->getPing() <= 150) {
            $session->checkPotentialCheat($event);
        }
    }

    public function onChat(PlayerChatEvent $event) : void {
        $player = $event->getPlayer();
        $session = $this->getHorus()->getSessionManager()->getSession($player);
        if(is_null($session)) return;

        if ($this->getHorus()->hasGoodTps() && $player->getNetworkSession()->getPing() <= 150) {
            $session->checkPotentialCheat($event);
        }
    }

    public function onReceive(DataPacketReceiveEvent $event) : void {
        $player = $event->getOrigin()->getPlayer();
        $packet = $event->getPacket();

        if(!$player instanceof Player) return;

        $session = $this->getHorus()->getSessionManager()->getSession($player);
        if (is_null($session)) return;

        if($this->getHorus()->hasGoodTps() && $player->getNetworkSession()->getPing() <= 150) {
            $session->checkPotentialCheat($packet);
        }
    }
}