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
use horus\command\CommandLoader;
use horus\listener\PlayerListener;
use horus\listener\SessionListener;
use horus\player\PlayerSessionManager;
use horus\task\async\UpdateBanwordsTask;
use pocketmine\plugin\PluginBase;
use pocketmine\utils\SingletonTrait;

final class Horus extends PluginBase
{
    use SingletonTrait;

    public const PREFIX = __CLASS__;

    public static array $banwords = [];
    public static int $banwordsFileSize = 0;

    private PlayerSessionManager $sessionManager;
    private CheckManager $checkManager;

    public function onLoad(): void
    {
        self::setInstance($this);

        $this->checkManager = new CheckManager();
        $this->sessionManager = new PlayerSessionManager($this);
    }

    public function onEnable(): void
    {
        $this->loadBanwords();
        CommandLoader::loadCommands($this);

        $this->getServer()->getPluginManager()->registerEvents(new SessionListener(), $this);
        $this->getServer()->getPluginManager()->registerEvents(new PlayerListener(), $this);
    }

    private function loadBanwords(): void
    {
        $directoryPath = __DIR__ . "/../../resources/";
        $filePath = $directoryPath . "banwords.txt";

        if (file_exists($filePath)) {
            $content = file_get_contents($filePath);
            Horus::$banwords = array_filter(array_map('trim', explode("\n", $content)));
            Horus::$banwordsFileSize = filesize($filePath);
        } else {
            Horus::$banwords = [];
            Horus::$banwordsFileSize = 0;
        }

        $this->getLogger()->info("Loading banwords from:" . $filePath);

        self::$banwordsFileSize = file_exists($filePath) ? filesize($filePath) : 0;
        $this->getScheduler()->scheduleRepeatingTask(
            new class ($filePath) extends \pocketmine\scheduler\Task {
                private string $path;

                public function __construct(string $path)
                {
                    $this->path = $path;
                }

                public function onRun(): void
                {
                    $task = new UpdateBanwordsTask($this->path, Horus::$banwordsFileSize);
                    \pocketmine\Server::getInstance()->getAsyncPool()->submitTask($task);
                }
            },
            1728000 // Once every 24 hours (20 ticks/sec * 60 sec * 60 min * 24 hr)
        );
    }

    public function getSessionManager(): PlayerSessionManager
    {
        return $this->sessionManager;
    }

    public function getCheckManager(): CheckManager
    {
        return $this->checkManager;
    }

    public function hasGoodTps(): bool
    {
        return $this->getServer()->getTicksPerSecondAverage() > 19.0;
    }
}
