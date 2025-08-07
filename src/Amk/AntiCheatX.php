<?php

namespace Amk;

use pocketmine\plugin\PluginBase;
use pocketmine\event\Listener;

use Amk\listener\AntiCheatListener;
use Amk\command\WarningCommand;

class AntiCheatX extends PluginBase implements Listener {

    public function onEnable(): void {
        $this->saveResource("config.yml");
        Utils::init();
        
        $this->getServer()->getPluginManager()->registerEvents($this, $this);
        $this->getServer()->getPluginManager()->registerEvents(new AntiCheatListener(), $this);
        $this->getServer()->getCommandMap()->register("warnings", new WarningCommand());
        $this->getLogger()->info("AntiCheatX has been enabled.");
        Utils::sendWebhookAlert("AntiCheatX has been conected");
    }
}