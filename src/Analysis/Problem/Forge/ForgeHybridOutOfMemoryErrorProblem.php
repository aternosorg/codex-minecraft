<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Forge;

use Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\VanillaModOutOfMemoryErrorProblem;
use Aternos\Codex\Minecraft\Analysis\Solution\Bukkit\BukkitPluginMemoryUsageSolution;

/**
 * {@see VanillaModOutOfMemoryErrorProblem} on Forge servers that also load Bukkit plugins, like Arclight or Mohist,
 * which suggests removing mods and plugins.
 */
class ForgeHybridOutOfMemoryErrorProblem extends VanillaModOutOfMemoryErrorProblem
{
    /**
     * @inheritDoc
     */
    protected function addSolutions(): void
    {
        parent::addSolutions();
        $this->addSolution(new BukkitPluginMemoryUsageSolution());
    }
}
