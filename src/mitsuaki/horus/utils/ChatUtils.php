<?php

declare(strict_types=1);

namespace mitsuaki\horus\utils;

use mitsuaki\horus\Horus;
use pocketmine\player\Player;

final class ChatUtils extends Utils {
    
    private static array $cooldown = [];
    public static array $msgLogs = [];
    public static array $lastPlayer = [];

    public static bool $chat = true;
    public static array $list = [
        "fdp",
        "niquer",
        "fils de pute",
        "fils de putte",
        "pute",
        "putte",
        "sale chien",
        "sombre sac",
        "gros sac",
        "connard",
        "connar",
        "konnard",
        "konnar",
        "connasse" ,
        "connase",
        "enculé",
        "enculer",
        "vas te faire enculé",
        "vas te faire enculer",
        "va te faire enculé",
        "va te faire enculer",
        "grognasse",
        "pd" ,
        "sale pd",
        "ta mère" ,
        "tas mère",
        "t'as mère" ,
        "t'a mère" ,
        "t as mère",
        "t a mère",
        "ton père",
        "con",
        "conne",
        "sale con",
        "sale conne",
        "abruti",
        "abrutie",
        "idiot",
        "idio",
        "idiots",
        "débiles ",
        "debiles",
        "débile",
        "debile",
        "grognasse",
        "salope"
    ];
    
    /**
     * Linear search method use for bad words system
     *
     * @param $string
     * @param array $contains
     * @return bool
     */
    public function contains($string, array $contains) : bool {
        for ($i = 0; $i < count($contains); $i++) {
            if ($contains[$i] === strtolower($string)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Check player message
     *
     * @param Player $player
     * @param string $message
     * @return bool
     */
    public function checkMessage(Player $player, string $message) : bool {
        $name = $player instanceof Player ? $player->getDisplayName() : $player->getName();
        $message = str_replace(" ", "", $message);

        if(!$player->getServer()->isOp($player->getName()) || !$player->hasPermission("bypass.chat")) {
            if($this->contains($message, self::$list)) {
                $player->sendMessage(Horus::PREFIX . "Please be courteous in your messages");
                return false;
            }
        }

        /*if(!$player->isOp()) {
            if(isset(self::$lastChat[$name])) {
                if(self::$lastChat[$name] === $message) {
                    $player->sendMessage(Horus::PREFIX . "You can't send the same message in succession");
                    return false;
                }
            }
        }*/

        if(!$player->getServer()->isOp($player->getName()) || !$player->hasPermission("bypass.chat")) {
            if(isset(self::$cooldown[$name])) {
                if(self::$cooldown[$name] > time()) {
                    $player->sendMessage(Horus::PREFIX . "Please don't write so quickly, in order to avoid spam a 3 seconds cooldown is in place. To reduce this cooldown you can buy a rank");
                    return false;
                }
            }
        }

        if(!$player->getServer()->isOp($player->getName()) || !$player->hasPermission("bypass.chat")) {
            $messageLength = strlen($message);

            if($messageLength > 3 && ($this->countUppercaseChars($message) / $messageLength) >= 0.75) {
                $player->sendMessage(Horus::PREFIX . "You cannot send a message with 75% capitals");
                return false;
            }
        }

        if(!$player->getServer()->isOp($player->getName()) || !$player->hasPermission("bypass.chat")) {
            if($this->isURL($message)) {
                $player->sendMessage(Horus::PREFIX . "Don't send link here please");
                return false;
            }
        }

        /*if (Mute::exists($player->getUniqueId()->toString())) {
            if (Mute::get($player->getUniqueId()->toString())[1] !== "indefinite" && strtotime("now") >= (int)Mute::get($player->getUniqueId()->toString())[1]) {
                Mute::del($player->getUniqueId()->toString());
            } else {
                $player->sendMessage(Horus::PREFIX . "You are mute !");
                return false;
            }
        }*/

        if(!$player->getServer()->isOp($player->getName())) {
            if(self::$chat === false) {
                $player->sendMessage(Horus::PREFIX . "The chat is desativate !");
                return false;
            }
        }

        try {
            self::$cooldown[$name] = time();
            self::$cooldown[$name] = self::$cooldown[$name] + 3;
            //self::$lastChat[$name] = $message;
        } catch(\Exception $exception) {
            return false;
        }

        return true;
    }

    /**
     * Count UpperCase in a string
     *
     * @param string $string
     * @return int
     */
    public function countUppercaseChars(string $string) : int {
        preg_match_all("/[A-Z]/", $string, $matches);

        return count($matches[0]);
    }

    /**
     * Detect if a string is an url
     *
     * @param string $link
     * @return bool
     */
    public function isURL(string $link) : bool {
        foreach(["http://","www.","https://", ".gg", "discord.gg/"] as $needle) {
            $res = strpos($link, $needle);
            if ($res !== false) {
                $link = str_replace(["http://","www.","https://", ".gg", "discord.gg/"], "", $link);
                $domain = explode(".", explode("/", $link)[0]);
                if (count($domain) <= 3 && count($domain) > 0) {
                    return true;
                }
                break;
            }
        }
        return false;
    }
}