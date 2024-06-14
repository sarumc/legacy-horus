<?php

declare(strict_types = 1);

namespace saru\horus\listener;

use pocketmine\event\Listener;
use pocketmine\event\player\PlayerJoinEvent;
use pocketmine\event\player\PlayerPreLoginEvent;
use pocketmine\event\player\PlayerQuitEvent;
use pocketmine\event\server\DataPacketSendEvent;
use pocketmine\network\mcpe\protocol\StartGamePacket;
use pocketmine\network\mcpe\protocol\types\PlayerMovementSettings;
use pocketmine\network\mcpe\protocol\types\PlayerMovementType;
use pocketmine\player\Player;
use pocketmine\utils\TextFormat;
use saru\core\player\SPlayer;
use saru\horus\Horus;

class SessionListener implements Listener {

    public function onPreLogin(PlayerPreLoginEvent $event) : void {
        $playerName = str_replace(" ", "_", $event->getPlayerInfo()->getUsername());
        $session = Horus::getInstance()->getSessionManager()->getSessionByName($playerName);

        if(!$session->player->isBan()) return;
        $ban = $session->player->getBan();

        $event->setKickFlag(
            PlayerPreLoginEvent::KICK_FLAG_PLUGIN,
            TextFormat::RED . "You were banned from the server ! \n" .
            TextFormat::AQUA . "Reason: {$ban->getReason()} \n\n" .
            "Expires:" . is_null($ban->getExpiration()) != null ? $ban->getExpiration()->format("m/d/y h:i A T") : "Never"
        );
    }

    public function sendPacket(DataPacketSendEvent $event): void {
        foreach($event->getPackets() as $packet) {
            if (!$packet instanceof StartGamePacket) return;

            $packet->playerMovementSettings = new PlayerMovementSettings(
                PlayerMovementType::SERVER_AUTHORITATIVE_V2_REWIND,
                40,
                false
            );
        }
    }

    public function onJoin(PlayerJoinEvent $event) : void {
        $player = $event->getPlayer();
        if(!$player instanceof SPlayer) return;

        Horus::getInstance()->getSessionManager()->setSession($player);
        Horus::getInstance()->getLogger()->info(TextFormat::YELLOW. "Horus is watching {$player->getName()}");
    }

    public function onQuit(PlayerQuitEvent $event) : void {
        $player = $event->getPlayer();
        if(!$player instanceof SPlayer) return;

        Horus::getInstance()->getSessionManager()->removeSession($player);
        Horus::getInstance()->getLogger()->info(TextFormat::YELLOW. "Horus isn't watching {$player->getName()} anymore");
    }
}