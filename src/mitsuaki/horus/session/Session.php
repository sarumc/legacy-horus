<?php

declare(strict_types=1);

namespace mitsuaki\horus\session;

use mitsuaki\horus\processing\ClickProcessor;
use mitsuaki\horus\utils\Utils;
use pocketmine\event\Event;
use pocketmine\network\mcpe\protocol\DataPacket;
use pocketmine\network\mcpe\protocol\ToastRequestPacket;
use pocketmine\player\Player;

class Session extends Utils {

    private Player $player;
    private int $lastToast = 0;
    public array|int $checkViolations = [];

    // try to do a processing update
    public ClickProcessor $clickProcessor;

    // Data : ToDo --> Move into processors
    public array $clicks = [];

    public function __construct(Player $player) {
        $this->player = $player;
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

    public function checkPotentialCheat($data) : void {
        foreach($this->getHorus()->getCheckManager()->getAllCheck() as $check) {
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