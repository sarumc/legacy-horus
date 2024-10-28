<?php

declare(strict_types=1);

namespace horus;

final class VersionInfo {
    public const NAME = 'Horus';
    public const VERSION = '1.0.0';
    public const AUTHOR = 'Saru Team';

    private static ?string $gitHash = null;

    public static function getGitHash(): string {
        if(!is_null(self::$gitHash)) {
            return self::$gitHash;
        }

        self::$gitHash = trim(shell_exec('git rev-parse --short HEAD'));
        return self::$gitHash;
    }

    public function getAuthor(): string {
        return self::AUTHOR;
    }

    public function __toString(): string {
        return self::NAME . ' v' . self::VERSION . ' (' . self::getGitHash() . ')';
    }
}