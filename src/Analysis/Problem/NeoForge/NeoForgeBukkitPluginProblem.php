<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\NeoForge;

use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * A jar in the mods folder is a plugin for Bukkit or software based on it, NeoForge can only load mods.
 */
class NeoForgeBukkitPluginProblem extends NeoForgeSkippedFileProblem
{
    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("neoforge-bukkit-plugin-problem", ["file-name" => $this->getFileName()]);
    }

    /**
     * Matches the warning while NeoForge searches the mods folder, which is repeated in the crash report:
     * [main/WARN] [net.neoforged.fml.loading.moddiscovery.ModDiscoverer/SCAN]: Skipping jar. File /server/mods/testplugin.jar is a Bukkit or Bukkit-implementor (Spigot, Paper, etc.) plugin and cannot be loaded
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return ['/File (?<path>[^\n]+?) is a Bukkit or Bukkit-implementor \(Spigot, Paper, etc\.\) plugin and cannot be loaded/'];
    }
}
