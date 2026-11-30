<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Bukkit;

use Aternos\Codex\Minecraft\Analysis\Solution\Bukkit\BukkitPluginAuthMeShutdownSolution;
use Aternos\Codex\Minecraft\Analysis\Solution\Bukkit\BukkitPluginConfigureSolution;
use Aternos\Codex\Minecraft\Analysis\Solution\Bukkit\BukkitPluginInstallDifferentVersionSolution;
use Aternos\Codex\Minecraft\Analysis\Solution\Bukkit\BukkitPluginRemoveSolution;
use Aternos\Codex\Minecraft\Translator\Translator;

class BukkitPluginAuthMeShutdownProblem extends BukkitSpecificPluginProblem
{
    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("authme-shutdown-problem");
    }

    /**
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return ['/\[AuthMe\] THE SERVER IS GOING TO SHUT DOWN AS DEFINED IN THE CONFIGURATION!/'];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        $this->addSolution(new BukkitPluginAuthMeShutdownSolution());
        $this->addSolution(new BukkitPluginConfigureSolution("AuthMe", "plugins/AuthMe/config.yml"));
        $this->addSolution(new BukkitPluginInstallDifferentVersionSolution("AuthMe"));
        $this->addSolution(new BukkitPluginRemoveSolution("AuthMe"));
    }
}