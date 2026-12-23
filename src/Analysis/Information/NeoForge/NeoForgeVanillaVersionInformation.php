<?php

namespace Aternos\Codex\Minecraft\Analysis\Information\NeoForge;

use Aternos\Codex\Minecraft\Analysis\Information\Vanilla\VanillaVersionInformation;

class NeoForgeVanillaVersionInformation extends VanillaVersionInformation
{
    /**
     * Matches the Minecraft version in the start lines of NeoForge or in the mod list, see NeoForgeVersionInformation:
     * 		Minecraft 26.3 (minecraft)
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return array_merge(parent::getPatterns(), [
            '/NeoForge mod loading, version ' . NeoForgeVersionInformation::getVersionPattern() . ', for MC (' . static::$vanillaVersionPattern . ')/',
            "/--fml\.mcVersion, (" . static::$vanillaVersionPattern . ")/",
            '/^\t\tMinecraft (?<version>' . static::$vanillaVersionPattern . ') \(minecraft\)/m'
        ]);
    }
}