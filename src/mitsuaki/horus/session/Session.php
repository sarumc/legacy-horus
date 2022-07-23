<?php

declare(strict_types=1);

namespace mitsuaki\horus\session;

use mitsuaki\horus\check\Check;
use mitsuaki\horus\check\combat\reach\ReachA;
use pocketmine\event\Event;
use pocketmine\network\mcpe\protocol\DataPacket;
use pocketmine\network\mcpe\protocol\ToastRequestPacket;
use pocketmine\player\Player;

class Session {

    private Player $player;

    /** @var Check[] */
    public array $checks = [];
    public int $lastToast = 0;

    public function __construct(Player $player) {
        $this->player = $player;

        $this->checks["ReachA"] = new ReachA();
    }

    public function getPlayer() : Player {
        return $this->player;
    }

    public function getName() : string {
        return $this->getPlayer()->getName();
    }

    public function getPing() : int {
        return $this->getPlayer()->getNetworkSession()->getPing();
    }

    public function checkPlayer($data) : void {
        foreach($this->checks as $check) {
            if($data instanceof Event) {
                $check->checkEvent($this, $data);
            }

            if($data instanceof DataPacket) {
                $check->checkClientPacket($this, $data);
                $check->checkServerPacket($this, $data);
            }
        }
    }

    public function sendToastMessage(string $title, string $body) : void {
        if(time() - $this->lastToast > 10) {
            $this->lastToast = time();

            $pk = ToastRequestPacket::create($title, $body);
            $this->getPlayer()->getNetworkSession()->sendDataPacket($pk);
        }
    }
}