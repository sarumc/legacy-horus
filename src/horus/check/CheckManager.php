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

namespace horus\check;

use horus\check\combat\autoclicker\AutoClickerA;
use horus\check\combat\autoclicker\AutoClickerB;
use horus\check\combat\autoclicker\AutoClickerC;
use horus\check\combat\autoclicker\AutoClickerD;
use horus\check\combat\autoclicker\AutoClickerE;
use horus\check\combat\killaura\KillAuraA;
use horus\check\combat\killaura\KillAuraB;
use horus\check\combat\reach\ReachA;
use horus\check\combat\reach\ReachB;
use horus\check\misc\ChatFilter;
use function get_class;

final class CheckManager {

	/** @var Check[] */
	private array $checks = [];

	public function __construct() {
		$this->checks["ReachA"] = new ReachA();
		$this->checks["ReachB"] = new ReachB();

		$this->checks["KillAuraA"] = new KillAuraA();
		$this->checks["KillAuraB"] = new KillAuraB();

		$this->checks["AutoClickerA"] = new AutoClickerA();
		$this->checks["AutoClickerB"] = new AutoClickerB();
		$this->checks["AutoClickerC"] = new AutoClickerC();
		$this->checks["AutoClickerD"] = new AutoClickerD();
		$this->checks["AutoClickerE"] = new AutoClickerE();

		$this->checks["ChatFilter"] = new ChatFilter();
	}

	/**
	 * Retrieves a Check object by its class name.
	 *
	 * @param Check $className The class name of the Check to retrieve.
	 * @return Check|null The Check object if found, or null if not found.
	 */
	public function getCheckByClass(Check $className) : ?Check {
		foreach ($this->checks as $check) {
			if(get_class($check) === $className) {
				return $check;
			}
		}

		return null;
	}

	/**
	 * Retrieves a Check object by its name.
	 *
	 * @param string $name The name of the check.
	 * @return Check|null The Check object if found, or null if not found.
	 */
	public function getCheckByName(string $name) : ?Check {
		return $this->checks[$name];
	}

	/**
	 * Retrieves all the registered checks.
	 *
	 * @return Check[] The registered Check objects.
	 */
	public function getChecks() : array {
		return $this->checks;
	}
}
