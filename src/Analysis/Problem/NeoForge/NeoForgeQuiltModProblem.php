<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\NeoForge;

use Aternos\Codex\Minecraft\Analysis\Solution\Mod\ModInstallVersionForDifferentModLoaderSolution;
use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * A jar in the mods folder is only a Quilt mod.
 */
class NeoForgeQuiltModProblem extends NeoForgeSkippedFileProblem
{
    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("neoforge-quilt-mod-problem", ["file-name" => $this->getFileName()]);
    }

    /**
     * Matches the warning while NeoForge searches the mods folder, which is repeated in the crash report:
     * [main/WARN] [net.neoforged.fml.loading.moddiscovery.ModDiscoverer/SCAN]: Skipping jar. File /server/mods/testquilt.jar is a Quilt mod and cannot be loaded
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return ['/File (?<path>[^\n]+?) is a Quilt mod and cannot be loaded/'];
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
