<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\NeoForge;

use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * A jar in the mods folder contains nothing that identifies it as a mod.
 * Jars of other software that NeoForge recognizes have their own problems, like NeoForgeForgeModProblem.
 */
class NeoForgeInvalidModFileProblem extends NeoForgeSkippedFileProblem
{
    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("neoforge-invalid-mod-file-problem", ["file-name" => $this->getFileName()]);
    }

    /**
     * Matches the warning while NeoForge searches the mods folder, which is repeated in the crash report:
     * [main/WARN] [net.neoforged.fml.loading.moddiscovery.ModDiscoverer/SCAN]: Skipping jar. File /server/mods/testplain.jar is not a valid mod file
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return ['/File (?<path>[^\n]+?) is not a valid mod file/'];
    }
}
