<?php

declare(strict_types=1);

namespace mitsuaki\horus\check;

use mitsuaki\horus\Horus;
use mitsuaki\horus\session\Session;
use mitsuaki\horus\discord\Discord;
use mitsuaki\horus\discord\types\Embed;
use mitsuaki\horus\discord\types\Message;
use mitsuaki\horus\utils\Utils;
use pocketmine\event\Event;
use pocketmine\network\mcpe\protocol\DataPacket;
use pocketmine\scheduler\ClosureTask;

abstract class Check extends Utils {
    public function __construct(private string $description) {}

    public function getName() : string {
        $arr = explode("\\", get_class($this));
        return $arr[count($arr) - 1];
    }

    public function getSettings(): array {
        return $this->getConfig()->getNested("detections.{$this->getName()}", []);
    }

    public function getOption($option, $default) {
        return $this->getSettings()[$option] ?? $default;
    }

    public function getMaxViolations() : int {
        return $this->getOption("max_vl", "0");
    }

    public function isEnabled(): bool {
        return $this->getOption("enabled", false);
    }

    public function fail(Session $session, array $data = []) : void {
        if(!isset($session->checkViolations[$this->getName()])) {
            $session->checkViolations[$this->getName()] = 0;
        }

        $session->checkViolations[$this->getName()]++;
        //$session->sendPopUp("Horus detections", "You gain one violations, please turn off your cheat, or you'll be ban.");

        if($session->checkViolations[$this->getName()] < $this->getMaxViolations()) {
            if($this->getConfig()->get("webhook")["alerts"]) {
                $msg = new Message();
                $msg->setUsername("Horus");
                $msg->setContent("{$session->getName()} failed for {$this->getName()} | [Violations={$session->checkViolations[$this->getName()]}]");
                $msg->setAvatarURL("https://media.discordapp.net/attachments/988895932160565338/1000372303676317756/logo.png?width=612&height=609");
                (new Discord($this->getConfig()->get("webhook")["url"]))->sendWebHook($msg);
            }

            //ToDo : Alert the staff ing via configurable command.
        }

        if($session->checkViolations[$this->getName()] >= $this->getMaxViolations()) {
            if($this->getOption("punishment_type", "ban")) {
                Horus::getInstance()->getScheduler()->scheduleRepeatingTask(new ClosureTask(function() use($session) : void {
                    $this->getServer()->getNameBans()->addBan($session->getName(), "Unfair Advantage ({$this->getName()})", (new \DateTime("now"))->modify("+30 day"));
                    $session->getPlayer()->kick(Horus::PREFIX . "§fYou've been banned from the network §fby §cHorus §ffor §cUnfair Advantage\n[Check] §7§l» §r{$this->getName()}\n§c[Duration] §7§l» §r30d");

                    if($this->getConfig()->get("webhook")["bans"] && $session->getPlayer()->isOnline()) {
                        $msg = new Message();
                        $msg->setUsername("Horus");
                        $msg->setContent("You just lacked a ban, shitty staff...");
                        $msg->setAvatarURL("https://media.discordapp.net/attachments/988895932160565338/1000372303676317756/logo.png?width=612&height=609");

                        $embed = new Embed();
                        $embed->setTitle($session->getName() . " has been banned by {$this->getName()} check");
                        $embed->setDescription("**Violations:** {$session->checkViolations[$this->getName()]}\n\n**Latency:** {$session->getPing()}\n\n**Mod:** Horus\n\n**Duration:** 30d");
                        $embed->setColor(16064030);
                        $embed->setFooter("Horus", "https://media.discordapp.net/attachments/988895932160565338/1000372303676317756/logo.png?width=612&height=609");
                        $embed->setTimestamp(new \DateTime("now"));

                        $msg->addEmbed($embed);
                        (new Discord($this->getConfig()->get("webhook")["url"]))->sendWebHook($msg);
                    }

                    $session->checkViolations[$this->getName()] = 0;
                    $this->getServer()->broadcastMessage(Horus::PREFIX . "§b{$session->getName()} §fhas been banned from the network for §c30d §fby §cHorus §ffor §cUnfair Advantage");
                }), 5);

            } else if($this->getOption("punishment_type", "kick")) {
                Horus::getInstance()->getScheduler()->scheduleRepeatingTask(new ClosureTask(function() use($session) : void {
                    $session->getPlayer()->kick(Horus::PREFIX . "§fYou've been kick from the network §fby §cHorus §ffor §cUnfair Advantage\n[Check] §7§l» §r{$this->getName()}\n§c[Duration] §7§l» §r30d");

                    $session->checkViolations[$this->getName()] = 0;
                }), 5);
            }
        }
    }

    public abstract function onEvent(Session $session, Event $event) : void;
    public abstract function onPacket(Session $session, DataPacket $packet) : void;
}