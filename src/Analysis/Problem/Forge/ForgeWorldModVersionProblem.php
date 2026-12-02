<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Forge;

use Aternos\Codex\Minecraft\Analysis\Solution\General\DoNothingSolution;
use Aternos\Codex\Minecraft\Analysis\Solution\Mod\ModInstallSolution;
use Aternos\Codex\Minecraft\Translator\Translator;

class ForgeWorldModVersionProblem extends ForgeModProblem
{
    protected string $currentVersion;
    protected string $expectedVersion;

    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("world-mod-version-problem", [
            "mod-name" => $this->getModName(),
            "mod-expected-version" => $this->getExpectedVersion(),
            "mod-current-version" => $this->getCurrentVersion()
        ]);
    }

    /**
     * Matches e.g.:
     * This world was saved with mod betterbuilderswands version 0.13.0 and it is now at version 0.11.1, things may not work well
     *
     * Forge also lists itself ("forge", or "Forge" and "FML" before 1.13), Minecraft and the mappings ("mcp") like mods.
     * They are skipped, because they are not mods the user could install, the Forge version is reported by ForgeWorldForgeVersionProblem.
     * Mods whose ID only starts with these names, like "forgemultipartcbe", are still matched.
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return ['/This world was saved with mod (?!(?:[Ff]orge|FML|mcp|minecraft) )(?<mod>\w+) version (?<expectedVersion>\S+) and it is now at version (?<currentVersion>[^,]+), things may not work well/'];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        $this->modName = $matches["mod"];
        $this->expectedVersion = $matches["expectedVersion"];
        $this->currentVersion = $matches["currentVersion"];

        $this->addSolution(new ModInstallSolution($this->getModName(), $this->getExpectedVersion()));
        $this->addSolution(new DoNothingSolution());
    }

    /**
     * @return string
     */
    public function getCurrentVersion(): string
    {
        return $this->currentVersion;
    }

    /**
     * @return string
     */
    public function getExpectedVersion(): string
    {
        return $this->expectedVersion;
    }
}