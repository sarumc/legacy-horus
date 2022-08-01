<?php

declare(strict_types=1);

namespace mitsuaki\horus\session;

use mitsuaki\horus\utils\Utils;
use pocketmine\event\Event;
use pocketmine\network\mcpe\protocol\DataPacket;
use pocketmine\player\Player;

class Session extends Utils {

    public Player $player, $lastEntityHit;
    public array|int $checkViolations, $clicks = [];

    public int $cps, $lastAttackTick = 0;
    public array $pitchMatch = [];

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
            if($check->isEnabled()) {
                if($data instanceof Event) {
                    $check->onEvent($this, $data);
                }

                if($data instanceof DataPacket) {
                    $check->onPacket($this, $data);
                }
            }
        }
    }

    public function getAllowedDistance(): float {
        $projected = $this->getPlayer()->isOnGround() ? 4 : 6.2;

        return ($this->getPing() * 0.010) + $projected;
    }

    public function addCps(): void {
        $time = microtime(true);
        array_unshift($this->clicks, $time);

        $this->cps = count(array_filter($this->clicks, function (float $t) use ($time): bool {
            return ($time - $t) <= 1;
        }));
    }

    public function setAttackData(Player $player, int $tick) : void {
        $this->lastEntityHit = $player;
        $this->lastAttackTick = $tick;
    }
}