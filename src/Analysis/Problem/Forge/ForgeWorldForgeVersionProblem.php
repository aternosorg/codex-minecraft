<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Forge;

use Aternos\Codex\Analysis\InsightInterface;
use Aternos\Codex\Minecraft\Analysis\Solution\Forge\ForgeInstallDifferentVersionSolution;
use Aternos\Codex\Minecraft\Analysis\Solution\General\DoNothingSolution;
use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * The world was saved with a different Forge version than the one that is installed now.
 *
 * Forge lists itself like a mod in the world, so the line is the same as the one of ForgeWorldModVersionProblem,
 * but the solution is to change the Forge version, not to install a mod.
 * If the world was saved with a newer Minecraft version, ForgeWorldUnknownRegistryTypeProblem
 * or ForgeWorldUnidentifiedMappingsProblem report the actual reason why it cannot be loaded.
 */
class ForgeWorldForgeVersionProblem extends ForgeProblem
{
    protected string $savedVersion;
    protected string $currentVersion;

    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("world-forge-version-problem", [
            "saved-version" => $this->getSavedVersion(),
            "current-version" => $this->getCurrentVersion()
        ]);
    }

    /**
     * Matches the Forge entry of the world, which is "forge" on Forge 1.13 and newer and "Forge" before, e.g.
     * This world was saved with mod forge version 31.2.57 and it is now at version 30.0.51, things may not work well
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return ['/This world was saved with mod [Ff]orge version (?<savedVersion>\S+) and it is now at version (?<currentVersion>[^,]+), things may not work well/'];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        $this->savedVersion = $matches["savedVersion"];
        $this->currentVersion = $matches["currentVersion"];

        $this->addSolution(new ForgeInstallDifferentVersionSolution());
        $this->addSolution(new DoNothingSolution());
    }

    /**
     * @return string the Forge version that saved the world
     */
    public function getSavedVersion(): string
    {
        return $this->savedVersion;
    }

    /**
     * @return string the Forge version that is installed now
     */
    public function getCurrentVersion(): string
    {
        return $this->currentVersion;
    }

    /**
     * @inheritDoc
     */
    public function isEqual(InsightInterface $insight): bool
    {
        return $insight instanceof static
            && $this->getSavedVersion() === $insight->getSavedVersion()
            && $this->getCurrentVersion() === $insight->getCurrentVersion();
    }
}
