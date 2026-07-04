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

namespace horus\task\async;

use horus\Horus;
use pocketmine\scheduler\AsyncTask;
use function explode;
use function file_exists;
use function file_get_contents;
use function filesize;
use function is_array;

class UpdateBanwordsTask extends AsyncTask
{
	private string $filePath;
	private int $lastFileSize;

	public function __construct(string $filePath, int $lastFileSize = 0)
	{
		$this->filePath = $filePath;
		$this->lastFileSize = $lastFileSize;
	}

	public function onRun() : void
	{
		if (!file_exists($this->filePath)) {
			$this->setResult(null);
			return;
		}

		$currentSize = filesize($this->filePath);
		if ($currentSize === $this->lastFileSize) {
			$this->setResult(['updated' => false]);
			return;
		}

		$content = file_get_contents($this->filePath);
		$this->setResult([
			'updated' => true,
			'content' => $content,
			'size' => $currentSize
		]);
	}

	public function onCompletion() : void
	{
		$result = $this->getResult();
		if (is_array($result) && $result['updated'] === true) {
			Horus::$banwords = explode("\n", $result['content']);
			Horus::$banwordsFileSize = $result['size'];
		}
	}
}
