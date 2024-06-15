<?php

declare(strict_types = 1);

namespace saru\horus\session;

use AllowDynamicProperties;
use pocketmine\event\Event;
use pocketmine\network\mcpe\protocol\DataPacket;
use saru\core\player\SPlayer;
use saru\horus\Horus;
use saru\horus\session\data\ClickData;
use saru\horus\session\data\HitData;

final class PlayerSession {

    public SPlayer $player;
    public array $checkViolations;

    public ClickData $clickData;
    public HitData $hitData;

    public function __construct(SPlayer $player) {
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

    public function getPlayer(): SPlayer {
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