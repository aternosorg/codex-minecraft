<?php

namespace Aternos\Codex\Minecraft\Analysis\Information\NeoForge;

use Aternos\Codex\Minecraft\Translator\Translator;

class NeoForgeVersionInformation extends NeoForgeInformation
{
    protected static string $versionPattern = "[0-9.]+(?:-beta)?";

    public function __construct()
    {
        $this->label = Translator::getInstance()->getTranslation("neoforge-version");
    }

    /**
     * Matches the NeoForge version in the start lines, in crash reports or in the mod list.
     * The mod list is the only source in logs of NeoForge 1.21.9 and newer that end while the mods are loaded:
     * [11:46:59] [main/INFO] [net.neoforged.fml.loading.moddiscovery.ModDiscoverer/]:
     *      Mod List:
     * 		Name Version (Mod Id)
     *
     * 		Minecraft 26.3 (minecraft)
     * 		NeoForge 26.3.0.119 (neoforge)
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return [
            '/NeoForge mod loading, version (' . static::$versionPattern . '),/',
            '/--fml\.neoForgeVersion, (' . static::$versionPattern . ')/',
            '/\tNeoForge: net\.neoforged:(' . static::$versionPattern . ')/',
            '/^\t\t\S*\s*\|\S*\s*\|neoforge\s*\|(' . static::$versionPattern . ')\s*\|/',
            '/^\t\tNeoForge (?<version>' . static::$versionPattern . ') \(neoforge\)/m'
        ];
    }

    /**
     * Get the NeoForge version pattern
     * @return string
     */
    public static function getVersionPattern(): string
    {
        return static::$versionPattern;
    }
}