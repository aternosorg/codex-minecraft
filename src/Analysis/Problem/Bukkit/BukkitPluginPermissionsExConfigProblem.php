<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Bukkit;

use Aternos\Codex\Minecraft\Analysis\Solution\Bukkit\BukkitPluginConfigureSolution;
use Aternos\Codex\Minecraft\Analysis\Solution\Bukkit\BukkitPluginRemoveSolution;
use Aternos\Codex\Minecraft\Translator\Translator;

class BukkitPluginPermissionsExConfigProblem extends BukkitSpecificPluginProblem
{
    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("pex-config-problem");
    }

    /**
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return ['/Your configuration must be fixed before PEX will enable/'];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        $this->addSolution(new BukkitPluginConfigureSolution("PermissionsEx", "plugins/PermissionsEx/permissions.yml"));
        $this->addSolution(new BukkitPluginRemoveSolution("PermissionsEx"));
    }
}