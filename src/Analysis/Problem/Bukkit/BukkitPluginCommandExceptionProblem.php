<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Bukkit;

use Aternos\Codex\Analysis\InsightInterface;
use Aternos\Codex\Minecraft\Analysis\Solution\Bukkit\BukkitPluginInstallDifferentVersionSolution;
use Aternos\Codex\Minecraft\Analysis\Solution\Bukkit\BukkitPluginRemoveSolution;
use Aternos\Codex\Minecraft\Translator\Translator;

class BukkitPluginCommandExceptionProblem extends BukkitPluginProblem
{
    protected string $command;

    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("plugin-command-exception-problem", [
            "plugin-name" => $this->getPluginName(),
            "command" => "/" . $this->getCommand()
        ]);
    }

    /**
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return ['/org\.bukkit\.command\.CommandException: Cannot execute command \'([^\']+)\' in plugin (' . static::PLUGIN_NAME . ')/'];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        $this->command = $matches[1];
        $this->pluginName = $matches[2];

        $this->addSolution(new BukkitPluginInstallDifferentVersionSolution($this->getPluginName()));
        $this->addSolution(new BukkitPluginRemoveSolution($this->getPluginName()));
    }

    /**
     * @param InsightInterface $insight
     * @return bool
     */
    public function isEqual(InsightInterface $insight): bool
    {
        return $insight instanceof static && parent::isEqual($insight) && $this->getCommand() === $insight->getCommand();
    }

    /**
     * @return string
     */
    public function getCommand(): string
    {
        return $this->command;
    }
}