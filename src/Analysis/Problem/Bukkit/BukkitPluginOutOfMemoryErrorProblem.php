<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Bukkit;

use Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\VanillaOutOfMemoryErrorProblem;
use Aternos\Codex\Minecraft\Analysis\Solution\Bukkit\BukkitPluginMemoryUsageSolution;

/**
 * {@see VanillaOutOfMemoryErrorProblem} on server software with plugins, which also suggests removing plugins.
 */
class BukkitPluginOutOfMemoryErrorProblem extends VanillaOutOfMemoryErrorProblem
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
