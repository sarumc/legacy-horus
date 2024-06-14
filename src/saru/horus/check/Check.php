<?php

declare(strict_types = 1);

namespace saru\horus\check;

use pocketmine\event\Event;
use pocketmine\network\mcpe\protocol\DataPacket;
use pocketmine\scheduler\ClosureTask;
use saru\horus\Horus;
use saru\horus\session\PlayerSession;

abstract class Check {

    public function __construct(private string $description) {}

    public function getName() : string {
        $arr = explode("\\", get_class($this));
        return $arr[count($arr) - 1];
    }

    public function fail(PlayerSession $session, array $data = []) : void {
        if(!isset($session->checkViolations[$this->getName()])) {
            $session->checkViolations[$this->getName()] = 0;
        }

        $session->checkViolations[$this->getName()]++;

        if($session->checkViolations[$this->getName()] < $this->getMaxViolations()) {
            // ToDo : use core-base logger for broadcasts alerts
        } else {
            Horus::getInstance()->getScheduler()->scheduleRepeatingTask(new ClosureTask(function() use($session) : void {
                $session->player->ban($session->player->getUniqueId()->toString(), "Unfair Advantage ({$this->getName()})", (new \DateTime("now"))->modify("+30 day"));
                $session->player->kick(Horus::PREFIX . "§fYou've been banned from the network §fby §cHorus §ffor §cUnfair Advantage\n[Check] §7§l» §r{$this->getName()}\n§c[Duration] §7§l» §r30d");
            }), 5);

            // ToDo : use core-base logger for broadcasts alerts

            $session->checkViolations[$this->getName()] = 0;
            // ToDO : use core-base logger for broadcasts alerts
        }
    }

    public abstract function getMaxViolations(): int;
    public abstract function onEvent(PlayerSession $session, Event $event) : void;
    public abstract function onPacket(PlayerSession $session, DataPacket $packet) : void;
}