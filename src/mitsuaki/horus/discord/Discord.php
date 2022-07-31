<?php

declare(strict_types=1);

namespace mitsuaki\horus\discord;

use mitsuaki\horus\discord\tasks\SendWebHookTask;
use mitsuaki\horus\discord\types\Embed;
use mitsuaki\horus\discord\types\Message;
use mitsuaki\horus\utils\Utils;

final class Discord extends Utils {

    protected string $url;

    public function __construct(string $url) {
        $this->url = $url;
    }

    public function isValidUrl() : bool {
        return filter_var($this->url, FILTER_VALIDATE_URL) !== false;
    }

    public function sendWebHook(Message|Embed $data) : void {
        $config = $this->getConfig()->get("webhook");
        if($config["enabled"]) {
            $this->getServer()->getAsyncPool()->submitTask(new SendWebHookTask($config["url"], $data));
        }
    }
}