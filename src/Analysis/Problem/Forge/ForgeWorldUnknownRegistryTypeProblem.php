<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Forge;

use Aternos\Codex\Minecraft\Analysis\Solution\Forge\ForgeInstallDifferentVersionSolution;
use Aternos\Codex\Minecraft\Analysis\Solution\Vanilla\VanillaWorldGenerateSolution;
use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * The world contains a registry that this Forge version does not know, so the server stops while loading it.
 * This happens when a world is loaded by an older Minecraft version than the one that saved it,
 * e.g. a world from Minecraft 1.9.4 on Forge for Minecraft 1.8.9.
 *
 * The line "This world was saved with mod Forge version ..." before it is reported by ForgeWorldForgeVersionProblem.
 * It also appears on harmless version changes, this problem is the actual reason for the stop.
 */
class ForgeWorldUnknownRegistryTypeProblem extends ForgeProblem
{
    protected string $registryName;

    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("world-unknown-registry-type-problem", [
            "registry-name" => $this->getRegistryName()
        ]);
    }

    /**
     * Matches e.g.:
     * [21:25:50] [Server thread/ERROR] [FML/]: An unknown persistent registry type "minecraft:potiontypes" has been encountered. This Forge instance cannot understand it.
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return ['/An unknown persistent registry type "(?<registry>[^"]+)" has been encountered\. This Forge instance cannot understand it\./'];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        $this->registryName = $matches["registry"];

        $this->addSolution(new ForgeInstallDifferentVersionSolution());
        $this->addSolution(new VanillaWorldGenerateSolution());
    }

    /**
     * @return string
     */
    public function getRegistryName(): string
    {
        return $this->registryName;
    }
}
