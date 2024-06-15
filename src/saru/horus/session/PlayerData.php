<?php

declare(strict_types = 1);

namespace saru\horus\session;

abstract class PlayerData {

    private PlayerSession $session;

    public function __construct(PlayerSession $session) {
        $this->session = $session;
    }

    public function getSession(): PlayerSession {
        return $this->session;
    }
}