<?php

/*
 *      __   __  _______  ______    __   __  _______
 *     |  | |  ||       ||    _ |  |  | |  ||       |
 *     |  |_|  ||   _   ||   | ||  |  | |  ||  _____|
 *     |       ||  | |  ||   |_||_ |  |_|  || |_____
 *     |       ||  |_|  ||    __  ||       ||_____  |
 *     |   _   ||       ||   |  | ||       | _____| |
 *     |__| |__||_______||___|  |_||_______||_______|
 *
 * Project: Horus - Anticheat for PocketMine-MP
 * License: GNU Lesser General Public License v3.0 or later
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 */

declare(strict_types = 1);

namespace horus\listener;

use horus\Horus;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerJoinEvent;
use pocketmine\event\player\PlayerPreLoginEvent;
use pocketmine\event\player\PlayerQuitEvent;
use pocketmine\event\server\DataPacketSendEvent;
use pocketmine\network\mcpe\protocol\StartGamePacket;
use pocketmine\network\mcpe\protocol\types\PlayerMovementSettings;
use pocketmine\network\mcpe\protocol\types\ServerAuthMovementMode;
use pocketmine\utils\TextFormat;
use function is_null;
use function str_replace;

class SessionListener implements Listener {

	public function onPreLogin(PlayerPreLoginEvent $event) : void {
		$playerName = str_replace(" ", "_", $event->getPlayerInfo()->getUsername());
		$session = Horus::getInstance()->getSessionManager()->getSessionByName($playerName);

		// if(!$session->player->isBan()) return;
		// $ban = $session->player->getBan();

		$event->setKickFlag(
			PlayerPreLoginEvent::KICK_FLAG_PLUGIN,
			TextFormat::RED . "You were banned from the server ! \n" .
			TextFormat::AQUA . "Reason: {$ban->getReason()} \n\n" .
			"Expires:" . is_null($ban->getExpiration()) != null ? $ban->getExpiration()->format("m/d/y h:i A T") : "Never"
		);
	}

	public function sendPacket(DataPacketSendEvent $event) : void {
		foreach($event->getPackets() as $packet) {
			if (!$packet instanceof StartGamePacket) return;

			$packet->playerMovementSettings = new PlayerMovementSettings(
				ServerAuthMovementMode::SERVER_AUTHORITATIVE_V3,
				40,
				false
			);
		}
	}

	public function onJoin(PlayerJoinEvent $event) : void {
		$player = $event->getPlayer();

		Horus::getInstance()->getSessionManager()->setSession($player);
		Horus::getInstance()->getLogger()->info(TextFormat::YELLOW . "Horus is watching {$player->getName()}");
	}

	public function onQuit(PlayerQuitEvent $event) : void {
		$player = $event->getPlayer();

		Horus::getInstance()->getSessionManager()->removeSession($player);
		Horus::getInstance()->getLogger()->info(TextFormat::YELLOW . "Horus isn't watching {$player->getName()} anymore");
	}
}
