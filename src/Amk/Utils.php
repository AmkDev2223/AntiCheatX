<?php

namespace Amk;

use pocketmine\Server;
use pocketmine\utils\Config;
use pocketmine\utils\Internet;
use pocketmine\network\Network;

class Utils {

    private static array $cooldowns = [];
    private static ?string $webhookUrl = null;

    public static function init(): void {
        $config = new Config(Server::getInstance()->getDataPath() . "plugin_data/AntiCheatX/config.yml", Config::YAML);
        self::$webhookUrl = $config->get("webhook-url", "");
    }

    public static function isInCooldown(string $playerName, string $reason, int $cooldownSeconds = 3): bool {
        $now = time();

        if (isset(self::$cooldowns[$playerName][$reason])) {
            $lastTime = self::$cooldowns[$playerName][$reason];
            if (($now - $lastTime) < $cooldownSeconds) {
                return true;
            }
        }

        self::$cooldowns[$playerName][$reason] = $now;
        return false;
    }

    public static function getWarningFileName(string $playerName): string {
        return Server::getInstance()->getDataPath() . "warnings/" . strtolower($playerName) . ".json";
    }
    
    public static function addWarning(string $playerName, string $reason): void {
        $file = self::getWarningFileName($playerName);
        $warnings = [];

        if (file_exists($file)) {
            $warnings = json_decode(file_get_contents($file), true) ?? [];
        }

        if (!isset($warnings[$reason])) {
            $warnings[$reason] = 0;
        }

        $warnings[$reason]++;

        file_put_contents($file, json_encode($warnings, JSON_PRETTY_PRINT));
    }

    public static function getWarnings(string $playerName): array {
        $file = self::getWarningFileName($playerName);
        if (!file_exists($file)) {
            return [];
        }

        return json_decode(file_get_contents($file), true) ?? [];
    }

    public static function resetWarnings(string $playerName): void {
        $file = self::getWarningFileName($playerName);
        if (file_exists($file)) {
            unlink($file);
        }
    }

    public static function setWarnings(string $playerName, array $warnings): void {
        $file = self::getWarningFileName($playerName);
        file_put_contents($file, json_encode($warnings, JSON_PRETTY_PRINT));
    }

    public static function broadcastToStaff(string $message): void {
        foreach (Server::getInstance()->getOnlinePlayers() as $staff) {
            if ($staff->hasPermission("alerts.permission")) {
                $staff->sendMessage($message);
            }
        }
    }
    public static function sendWebhookAlert(string $message): void {
      if (empty(self::$webhookUrl)) {
        Server::getInstance()->getLogger()->info("[AntiCheatX] Webhook URL is not set.");
        return;
      }
      $urlParts = parse_url(self::$webhookUrl);
      if (!$urlParts || !isset($urlParts['host'], $urlParts['path'])) {
        Server::getInstance()->getLogger()->error("[AntiCheatX] Webhook URL invalid.");
        return;
      }
      $host = $urlParts['host'];
      $path = $urlParts['path'];
      if (isset($urlParts['query'])) {
        $path .= '?' . $urlParts['query'];
      }
      $payload = json_encode(['content' => $message], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
      $contentLength = strlen($payload);
      $errno = 0;
      $errstr = "";
      $fp = @fsockopen("ssl://{$host}", 443, $errno, $errstr, 10);
      if (!$fp) {
        Server::getInstance()->getLogger()->error("[AntiCheatX] Socket connection failed: $errstr ($errno)");
        return;
      }
      $out = "POST {$path} HTTP/1.1\r\n";
      $out .= "Host: {$host}\r\n";
      $out .= "User-Agent: AntiCheatX\r\n";
      $out .= "Content-Type: application/json\r\n";
      $out .= "Content-Length: {$contentLength}\r\n";
      $out .= "Connection: close\r\n\r\n";
      $out .= $payload;
      fwrite($fp, $out);
      
      while (!feof($fp)) {
        fgets($fp, 1024);
      }
      fclose($fp);
      Server::getInstance()->getLogger()->info("[AntiCheatX] Webhook sent successfully (socket).");
    }
}