<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\NeoForge;

use Aternos\Codex\Minecraft\Analysis\Solution\Mod\ModInstallVersionForDifferentModLoaderSolution;
use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * A jar in the mods folder is a mod for Forge, or for NeoForge 1.20.4 and older, which used the same metadata file.
 */
class NeoForgeForgeModProblem extends NeoForgeSkippedFileProblem
{
    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("neoforge-forge-mod-problem", ["file-name" => $this->getFileName()]);
    }

    /**
     * Matches the warning while NeoForge searches the mods folder, which is repeated in the crash report:
     * [main/WARN] [net.neoforged.fml.loading.moddiscovery.ModDiscoverer/SCAN]: Skipping jar. File /server/mods/testforge.jar is for Minecraft Forge or an older version of NeoForge, and cannot be loaded
     *
     * or a mod for Forge 1.12 and older:
     * [main/WARN] [net.neoforged.fml.loading.moddiscovery.ModDiscoverer/SCAN]: Skipping jar. File /server/mods/testoldforge.jar is for an old version of Minecraft Forge and cannot be loaded
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return [
            '/File (?<path>[^\n]+?) is for Minecraft Forge or an older version of NeoForge, and cannot be loaded/',
            '/File (?<path>[^\n]+?) is for an old version of Minecraft Forge and cannot be loaded/'
        ];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        parent::setMatches($matches, $patternKey);

        $this->addSolution(new ModInstallVersionForDifferentModLoaderSolution($this->getFileName(), "NeoForge"));
    }
}
