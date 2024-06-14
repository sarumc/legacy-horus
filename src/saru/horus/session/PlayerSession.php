<?php

declare(strict_types = 1);

namespace saru\horus\session;

use pocketmine\event\Event;
use pocketmine\network\mcpe\protocol\DataPacket;
use saru\core\player\SPlayer;
use saru\horus\Horus;

final class PlayerSession {

    public SPlayer $player, $lastEntityHit;
    public array $checkViolations, $clicks = [];

    public int $cps, $lastAttackTick = 0;
    public array $pitchMatch = [];

    public function __construct(SPlayer $player) {
        $this->player = $player;
    }

    public function check($data): void {
        foreach(Horus::getInstance()->getCheckManager()->getChecks() as $check) {
            if ($data instanceof Event) {
                $check->onEvent($this, $data);
            }

            if ($data instanceof DataPacket) {
                $check->onPacket($this, $data);
            }
        }
    }

    public function addCps(): void {
        $time = microtime(true);
        array_unshift($this->clicks, $this->player);

        $this->cps = count(array_filter($this->clicks, function (float $t) use ($time): bool {
            return ($time - $t) <= 1;
        }));
    }
}