<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\NeoForge;

use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * OptiFine is in the mods folder, but it does not work with this NeoForge version.
 */
class NeoForgeOptiFineProblem extends NeoForgeSkippedFileProblem
{
    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("neoforge-optifine-problem", ["file-name" => $this->getFileName()]);
    }

    /**
     * Matches the warning while NeoForge searches the mods folder, which is repeated in the crash report:
     * [main/WARN] [net.neoforged.fml.loading.moddiscovery.ModDiscoverer/SCAN]: Skipping jar. File /server/mods/testoptifine.jar is an incompatible version of OptiFine
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return ['/File (?<path>[^\n]+?) is an incompatible version of OptiFine/'];
    }
}
