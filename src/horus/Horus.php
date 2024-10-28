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

declare(strict_types=1);

namespace horus;

use horus\check\CheckManager;
use horus\listener\PlayerListener;
use horus\listener\SessionListener;
use horus\session\PlayerSessionManager;
use pocketmine\plugin\PluginBase;
use pocketmine\utils\SingletonTrait;

final class Horus extends PluginBase {
	use SingletonTrait;

	public const PREFIX = __CLASS__;

	private PlayerSessionManager $sessionManager;
	private CheckManager $checkManager;

	public function onLoad() : void {
		self::setInstance($this);

		$this->checkManager = new CheckManager();
		$this->sessionManager = new PlayerSessionManager($this);
	}

	public function onEnable() : void {

		$this->getServer()->getPluginManager()->registerEvents(new SessionListener(), $this);
		$this->getServer()->getPluginManager()->registerEvents(new PlayerListener(), $this);
	}

	public function getSessionManager() : PlayerSessionManager{
		return $this->sessionManager;
	}

	public function getCheckManager() : CheckManager {
		return $this->checkManager;
	}

	public function hasGoodTps() : bool {
		return $this->getServer()->getTicksPerSecondAverage() > 19.0;
	}
}
