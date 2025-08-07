<?php

namespace Amk\command;

use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\Server;
use pocketmine\utils\TextFormat as TF;
use Amk\Utils;

class WarningCommand extends Command {

    public function __construct() {
        parent::__construct("warnings");
        $this->setPermission("warning.command.permission");
    }

    public function execute(CommandSender $sender, string $label, array $args): void {
        if (!$this->testPermission($sender)) return;

        if (count($args) < 1) {
            $sender->sendMessage(TF::RED . "/warnings <player>");
            $sender->sendMessage(TF::RED . "/warnings reset <player>");
            $sender->sendMessage(TF::RED . "/warnings remove <player> <type>");
            return;
        }

        $sub = strtolower($args[0]);

        if ($sub === "reset") {
            if (count($args) < 2) {
                $sender->sendMessage(TF::RED . "Use: /warnings reset <player>");
                return;
            }

            $player = Server::getInstance()->getPlayerByPrefix($args[1]);
            $name = $player?->getName() ?? $args[1];

            Utils::resetWarnings($name);
            $sender->sendMessage(TF::GREEN . "You clean all the warnings of {$name}.");
            return;
        }

        if ($sub === "remove") {
            if (count($args) < 3) {
                $sender->sendMessage(TF::RED . "Use: /warnings remove <player> <type>");
                return;
            }

            $player = Server::getInstance()->getPlayerByPrefix($args[1]);
            $name = $player?->getName() ?? $args[1];

            $type = ucfirst(strtolower($args[2]));

            if (!in_array($type, ["AutoClick", "KillAura", "Reach"])) {
                $sender->sendMessage(TF::RED . "Invalid type try: AutoClick, KillAura or Reach.");
                return;
            }

            $warnings = Utils::getWarnings($name);

            if (!isset($warnings[$type])) {
                $sender->sendMessage(TF::YELLOW . "$name does not have warnings of type: $type.");
                return;
            }

            unset($warnings[$type]);
            Utils::setWarnings($name, $warnings);

            $sender->sendMessage(TF::GREEN . "you clean all the warnings of type $type of $name.");
            return;
        }

        $player = Server::getInstance()->getPlayerByPrefix($args[0]);
        $name = $player?->getName() ?? $args[0];

        $warnings = Utils::getWarnings($name);

        if (empty($warnings)) {
            $sender->sendMessage(TF::YELLOW . "$name does not have warnings.");
            return;
        }

        $sender->sendMessage(TF::GOLD . "$name " . TF::GRAY . "| " . TF::YELLOW . "Warnings:");
        foreach ($warnings as $type => $count) {
            $sender->sendMessage(TF::YELLOW . "$type: " . TF::RED . $count);
        }
    }
}