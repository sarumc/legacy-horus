<?php

declare(strict_types=1);

namespace mitsuaki\horus\listener;

use mitsuaki\horus\Horus;
use mitsuaki\horus\utils\Utils;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerJoinEvent;
use pocketmine\event\player\PlayerPreLoginEvent;
use pocketmine\event\player\PlayerQuitEvent;
use pocketmine\event\server\DataPacketSendEvent;
use pocketmine\network\mcpe\protocol\StartGamePacket;
use pocketmine\network\mcpe\protocol\types\PlayerMovementSettings;
use pocketmine\network\mcpe\protocol\types\PlayerMovementType;
use pocketmine\Server;
use pocketmine\utils\TextFormat;

class ConnectionListener extends Utils implements Listener{

    public function onPreLogin(PlayerPreLoginEvent $event) : void {
        foreach(Server::getInstance()->getNameBans()->getEntries() as $entry) {
            if($entry->getSource() === "Horus" && $entry->getName() === $event->getPlayerInfo()->getUsername()) {
                $event->setKickReason(PlayerPreLoginEvent::KICK_REASON_PLUGIN, /* 0x0 */
                    Horus::PREFIX . "§c You were banned from the server ! \n" .
                    TextFormat::AQUA . "Reason: {$entry->getReason()} \n\n
                    Expires:" . is_null($entry->getExpires()) != null ? $entry->getExpires()->format("m/d/y h:i A T") : "Never"
                );
            }
        }
    }

    public function sendPacket(DataPacketSendEvent $event): void {
        foreach($event->getPackets() as $packet) {
            if ($packet instanceof StartGamePacket) {
                $packet->playerMovementSettings = new PlayerMovementSettings(
                    PlayerMovementType::SERVER_AUTHORITATIVE_V2_REWIND,
                    40,
                    false
                );
            }
        }
    }

    public function onJoin(PlayerJoinEvent $event) : void {
        $player = $event->getPlayer();
        $this->getHorus()->getSessionManager()->openSession($player);

        $this->getHorus()->getLogger()->info(TextFormat::YELLOW. "Horus is watching {$player->getName()}");
        //$event->setJoinMessage("");
    }

    public function onQuit(PlayerQuitEvent $event) : void {
        $player = $event->getPlayer();
        $this->getHorus()->getSessionManager()->closeSession($player);

        $this->getHorus()->getLogger()->info(TextFormat::YELLOW. "Horus isn't watching {$player->getName()} anymore");
        //$event->setQuitMessage("");
    }
}