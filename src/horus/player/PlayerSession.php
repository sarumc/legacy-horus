<?php

declare(strict_types = 1);

namespace horus\session;

use horus\Horus;
use horus\session\data\ClickData;
use horus\session\data\HitData;
use pocketmine\event\Event;
use pocketmine\network\mcpe\protocol\DataPacket;
use pocketmine\player\Player;

final class PlayerSession {

    public Player $player;
    public array $checkViolations;

    public ClickData $clickData;
    public HitData $hitData;

    public function __construct(Player $player) {
        $this->player = $player;

        $this->checkViolations = [];
        $this->clickData = new ClickData($this);
        $this->hitData = new HitData($this);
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

    public function getPlayer(): Player {
        return $this->player;
    }

    public function getCheckViolations(): array {
        return $this->checkViolations;
    }

    public function getClickData(): ClickData {
        return $this->clickData;
    }

    public function getHitData(): HitData {
        return $this->hitData;
    }
}