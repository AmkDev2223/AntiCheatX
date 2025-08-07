<?php

namespace Amk\listener;

use pocketmine\event\Listener;
use pocketmine\event\server\DataPacketReceiveEvent;
use pocketmine\math\Vector3;
use pocketmine\player\GameMode;
use pocketmine\Server;
use pocketmine\network\mcpe\protocol\LevelSoundEventPacket;

use Amk\Utils;
use Amk\AntiCheatX;

class AntiCheatListener implements Listener {
  
    private array $clicks = [];
    private array $lastCps = [];
    private array $lastCheck = [];

    public function onDataPacketReceive(DataPacketReceiveEvent $ev): void {
        $packet = $ev->getPacket();
        $player = $ev->getOrigin()->getPlayer();

        if ($player === null || $player->getGamemode() === GameMode::CREATIVE()) {
            return;
        }

        if ($packet instanceof LevelSoundEventPacket && $packet->sound === LevelSoundEventPacket::SOUND_ATTACK_NODAMAGE) {
            $target = $player->getWorld()->getEntity($packet->extraData);
            
            $name = $player->getName();
            $now = time();

            if (!isset($this->clicks[$name])) {
                $this->clicks[$name] = [];
                $this->lastCps[$name] = -1;
                $this->lastCheck[$name] = $now;
            }

            $this->clicks[$name][] = microtime(true);

            $this->clicks[$name] = array_filter($this->clicks[$name], function ($time) {
                return $time > microtime(true) - 1;
            });

            $currentCps = count($this->clicks[$name]);

            if (($now - $this->lastCheck[$name]) >= 3) {
                if ($currentCps === $this->lastCps[$name] && $currentCps >= 7) {
                    if (!Utils::isInCooldown($name, "AutoClick")) {
                        $this->flag($name, "AutoClick", "Consistent CPS: $currentCps");
                    }
                }
                $this->lastCps[$name] = $currentCps;
                $this->lastCheck[$name] = $now;
            }

            if ($target !== null) {
                $distance = $player->getPosition()->distance($target->getPosition());

                if ($distance > 3.2) {
                    if (Utils::isInCooldown($player->getName(), "Reach")) return;
                    $this->flag($player->getName(), "Reach", "Reach distance: $distance");
                    return;
                }

                $playerDirection = $player->getDirectionVector()->normalize();
                $vectorToTarget = $target->getPosition()->subtract($player->getPosition())->normalize();

                $dotProduct = $playerDirection->dot($vectorToTarget);

                if ($dotProduct < 0.85) {
                    if (Utils::isInCooldown($player->getName(), "KillAura")) return;
                    $this->flag($player->getName(), "KillAura", "DotProduct: $dotProduct");
                    return;
                }
            }
        }
    }

    private function flag(string $playerName, string $reason, string $details): void {
        WarningManager::addWarning($playerName, $reason);

        $msgStaff = "§c[AntiCheatX] §f$playerName flagged for §e$reason §7($details)";
        Utils::broadcastToStaff($msgStaff);

        $msgWebhook = "🚨 **$playerName** have a new alert for **$reason** — details: `$details`";
        Utils::sendWebhookAlert($msgWebhook);
    }
}