<?php

declare(strict_types=1);

namespace mitsuaki\horus\check\combat;

use mitsuaki\horus\check\Check;
use mitsuaki\horus\Horus;
use mitsuaki\horus\session\Session;
use pocketmine\event\entity\EntityDamageByChildEntityEvent;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\event\Event;
use pocketmine\network\mcpe\protocol\DataPacket;
use pocketmine\player\Player;

class SwitchCombo extends Check {

    public function __construct() {
        parent::__construct("Check if the player do switch combo");
    }

    public function getMaxViolations() : int {
        return 3;
    }

    public function checkEvent(Session $session, Event $event) : void {
        $player = $session->getPlayer();

        if($event instanceof EntityDamageEvent) {
            if($event->getModifier(EntityDamageEvent::MODIFIER_PREVIOUS_DAMAGE_COOLDOWN) < 0.0) {
                $player->sendMessage(Horus::PREFIX . "You can't use the switch combo glitch in this server");
                $this->fail($session);
            }
        }
    }

    public function checkClientPacket(Session $session, DataPacket $packet) : void {}
    public function checkServerPacket(Session $session, DataPacket $packet) : void {}
}