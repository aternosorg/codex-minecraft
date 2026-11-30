<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Pocketmine;

use Aternos\Codex\Minecraft\Analysis\Solution\Bukkit\BukkitPluginRemoveSolution;
use Aternos\Codex\Minecraft\Analysis\Solution\Pocketmine\PocketminePluginInstallSolution;
use Aternos\Codex\Minecraft\Translator\Translator;

class PocketminePluginDependencyProblem extends PocketminePluginProblem
{
    protected string $dependencyPluginName;

    /**
     * @return string
     */
    public function getDependencyPluginName(): string
    {
        return $this->dependencyPluginName;
    }

    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("plugin-dependency-problem", [
            "plugin-name" => $this->getPluginName(),
            "dependency-plugin-name" => $this->getDependencyPluginName()
        ]);
    }

    /**
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return ["/Could not load plugin '(.+)': Unknown dependency: (.+)/"];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        $this->pluginName = $matches[1];
        $this->dependencyPluginName = $matches[2];

        $this->addSolution(new PocketminePluginInstallSolution($this->getDependencyPluginName()));
        $this->addSolution(new BukkitPluginRemoveSolution($this->getPluginName()));
    }
}