<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\NeoForge;

use Aternos\Codex\Minecraft\Analysis\Solution\Mod\ModInstallVersionForDifferentModLoaderSolution;
use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * A jar in the mods folder is only a Fabric mod (it has a fabric.mod.json and no neoforge.mods.toml).
 * NeoForge skips the file and starts without it.
 */
class NeoForgeFabricModProblem extends NeoForgeSkippedFileProblem
{
    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("neoforge-fabric-mod-problem", ["file-name" => $this->getFileName()]);
    }

    /**
     * Matches the warning while NeoForge searches the mods folder:
     * [22:12:05.944] [main/WARN] [loading.moddiscovery.ModDiscoverer/SCAN]: Skipping jar. File mods/fabric-language-kotlin-1.13.2+kotlin.2.1.20.jar is a Fabric mod and cannot be loaded
     *
     * and the same issue in the crash report, if the server crashes for another reason:
     * 	Failure message: File /home/container/mods/paginatedadvancements-2.5.1.jar is a Fabric mod and cannot be loaded
     *
     * The path is relative or absolute, with slashes or backslashes, depending on the system and the NeoForge version.
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return ['/File (?<path>[^\n]+?) is a Fabric mod and cannot be loaded/'];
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
