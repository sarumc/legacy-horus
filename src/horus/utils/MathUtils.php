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

namespace horus\utils;

use pocketmine\player\Player;

use function abs;
use function array_reduce;
use function array_sum;
use function count;
use function intval;
use function pow;
use function sort;
use function sqrt;

final class MathUtils
{
    private const float VARIANCE_THRESHOLD = 1e-10;

    /**
     * Calculates the allowed distance based on the player's ping and whether they are on ground.
     *
     * @param Player $player The player
     * @return float The allowed distance
     */
    public static function getAllowedDistance(Player $player): float
    {
        $threshold = $player->getNetworkSession()->getPing() * 0.010;
        return $threshold + ($player->isOnGround() ? 4.0 : 6.2);
    }

    /**
     * Calculates the angular distance between two angles in degrees.
     *
     * @param float $angle1 First angle
     * @param float $angle2 Second angle
     * @return float The angular distance
     */
    public static function getDistanceBetweenAngles(float $angle1, float $angle2): float
    {
        $distance = abs($angle1 - $angle2) % 360.0;
        if ($distance > 180.0) {
            $distance = 360.0 - $distance;
        }
        return $distance;
    }

    /**
     * Calculates the standard deviation of numbers in an array.
     *
     * @param array $nums The array of numbers
     * @return float The standard deviation
     */
    public static function getStandardDeviation(array $nums): float
    {
        $count = count($nums);
        if ($count < 1) {
            return 0.0;
        }

        $average = array_sum($nums) / $count;
        $variance = array_reduce($nums, fn ($carry, $num) => $carry + pow($num - $average, 2), 0.0);

        return sqrt($variance / $count);
    }

    /**
     * Calculates the kurtosis of a set of numerical data.
     *
     * @param array $data The data
     * @return float The kurtosis
     */
    public static function getKurtosis(array $data): float
    {
        $count = count($data);
        if ($count < 3) {
            return 0.0;
        }

        $average = array_sum($data) / $count;
        $variance = array_reduce($data, fn ($carry, $num) => $carry + pow($num - $average, 2), 0.0);
        $varianceSquared = array_reduce($data, fn ($carry, $num) => $carry + pow($num - $average, 4), 0.0);

        if ($variance < self::VARIANCE_THRESHOLD) {
            return 0.0;
        }

        $effFirst = $count * ($count + 1) / (($count - 1) * ($count - 2) * ($count - 3));
        $effSecond = 3 * pow($count - 1, 2) / (($count - 2) * ($count - 3));

        return $effFirst * ($varianceSquared / pow($variance / $count, 2)) - $effSecond;
    }

    /**
     * Calculates the variance of a set of numerical data.
     *
     * @param array $data The data
     * @return float The variance
     */
    public static function getVariance(array $data): float
    {
        $count = count($data);
        if ($count < 1) {
            return 0.0;
        }

        $mean = array_sum($data) / $count;
        $variance = array_reduce($data, fn ($carry, $num) => $carry + pow($num - $mean, 2), 0.0);

        return $variance / $count;
    }

    /**
     * Calculates the skewness of a set of numerical data.
     *
     * @param array $data The data
     * @return float The skewness
     */
    public static function getSkewness(array $data): float
    {
        $count = count($data);
        if ($count < 1) {
            return 0.0;
        }

        $mean = array_sum($data) / $count;
        $sortedData = $data;
        sort($sortedData);

        $median = ($count % 2 !== 0) ? $sortedData[intval($count / 2)] : ($sortedData[intval(($count - 1) / 2)] + $sortedData[intval($count / 2)]) / 2;
        $variance = self::getVariance($data);

        return $variance > self::VARIANCE_THRESHOLD ? 3 * ($mean - $median) / $variance : 0.0;
    }
}
