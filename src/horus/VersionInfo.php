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

use function is_null;
use function shell_exec;
use function trim;

final class VersionInfo {
	public const NAME = 'Horus';
	public const VERSION = '1.0.0';
	public const IS_DEVELOPMENT_BUILD = true;
	public const AUTHOR = 'Saru Team';

	private static ?string $gitHash = null;

	public static function getGitHash() : string {
		if(!is_null(self::$gitHash)) {
			return self::$gitHash;
		}

		self::$gitHash = trim(shell_exec('git rev-parse --short HEAD'));
		return self::$gitHash;
	}

	public function getAuthor() : string {
		return self::AUTHOR;
	}

	public function getBuildStatus() : string {
		return self::IS_DEVELOPMENT_BUILD ? "dev" : "prod";
	}

	public function __toString() : string {
		return self::NAME . ' v' . self::VERSION . ' (' . self::getGitHash() . ') - ' . $this->getBuildStatus();
	}
}
