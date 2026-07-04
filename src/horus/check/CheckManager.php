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

namespace horus\check;

use horus\check\combat\autoclicker\AutoClickerA;
use horus\check\combat\autoclicker\AutoClickerB;
use horus\check\combat\autoclicker\AutoClickerC;
use horus\check\combat\autoclicker\AutoClickerD;
use horus\check\combat\autoclicker\AutoClickerE;
use horus\check\combat\criticals\CriticalsA;
use horus\check\combat\killaura\KillAuraA;
use horus\check\combat\killaura\KillAuraB;
use horus\check\combat\reach\ReachA;
use horus\check\combat\reach\ReachB;
use horus\check\combat\scaffold\ScaffoldA;
use horus\check\combat\velocity\VelocityA;
use horus\check\misc\ChatFilter;
use horus\check\movement\airjump\AirJumpA;
use horus\check\movement\fly\FlyA;
use horus\check\movement\fly\FlyB;
use horus\check\movement\glide\GlideA;
use horus\check\movement\jesus\JesusA;
use horus\check\movement\noclip\NoClipA;
use horus\check\movement\nofall\NoFallA;
use horus\check\movement\speed\SpeedA;
use horus\check\movement\speed\SpeedB;
use horus\check\movement\timer\TimerA;
use horus\check\packet\badpackets\BadPacketsA;
use horus\check\packet\badpackets\BadPacketsB;
use horus\check\packet\badpackets\BadPacketsC;
use horus\check\packet\badpackets\BadPacketsD;
use horus\check\packet\badpackets\BadPacketsE;
use horus\check\world\nuker\NukerA;

final class CheckManager
{
	/** @var Check[] */
	private array $checks = [];

	public function __construct()
	{
		$this->register(new ReachA());
		$this->register(new ReachB());
		$this->register(new KillAuraA());
		$this->register(new KillAuraB());
		$this->register(new AutoClickerA());
		$this->register(new AutoClickerB());
		$this->register(new AutoClickerC());
		$this->register(new AutoClickerD());
		$this->register(new AutoClickerE());
		$this->register(new CriticalsA());
		$this->register(new ScaffoldA());
		$this->register(new VelocityA());

		$this->register(new FlyA());
		$this->register(new FlyB());
		$this->register(new SpeedA());
		$this->register(new SpeedB());
		$this->register(new TimerA());
		$this->register(new NoFallA());
		$this->register(new GlideA());
		$this->register(new NoClipA());
		$this->register(new JesusA());
		$this->register(new AirJumpA());

		$this->register(new NukerA());

		$this->register(new BadPacketsA());
		$this->register(new BadPacketsB());
		$this->register(new BadPacketsC());
		$this->register(new BadPacketsD());
		$this->register(new BadPacketsE());

		$this->register(new ChatFilter());
	}

	private function register(Check $check) : void
	{
		$this->checks[$check->getName()] = $check;
	}

	public function getCheckByName(string $name) : ?Check
	{
		return $this->checks[$name] ?? null;
	}

	/** @return Check[] */
	public function getChecks() : array
	{
		return $this->checks;
	}
}
