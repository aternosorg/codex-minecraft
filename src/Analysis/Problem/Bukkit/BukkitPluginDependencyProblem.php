<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Bukkit;

use Aternos\Codex\Analysis\InsightInterface;
use Aternos\Codex\Minecraft\Analysis\Solution\Bukkit\BukkitPluginInstallSolution;
use Aternos\Codex\Minecraft\Translator\Translator;

class BukkitPluginDependencyProblem extends BukkitPluginFileProblem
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
     * Matches both formats of the dependency name; the branch reset puts it into one group:
     * Could not load 'plugins/Example.jar' in folder 'plugins'
     * org.bukkit.plugin.UnknownDependencyException: Languagy
     *
     * Could not load 'plugins/LuckPermsChat-2.0.2.jar' in folder 'plugins'
     * org.bukkit.plugin.UnknownDependencyException: Unknown dependency Multiverse-Core. Please download and install Multiverse-Core to run this plugin.
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return [
            '/Could not load \'(plugins[\/\\\\][^\']+\.jar)\' in (?:folder )?\'([^\']+)\''
            . '\norg\.bukkit\.plugin\.UnknownDependencyException: (?|(?<dependency>' . static::PLUGIN_NAME . ')\n'
            . '|Unknown dependency (?<dependency>' . static::PLUGIN_NAME . ')\.)/'];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        parent::setMatches($matches, $patternKey);

        $this->dependencyPluginName = $matches["dependency"];
        $this->addSolution(new BukkitPluginInstallSolution($this->getDependencyPluginName()));
    }

    /**
     * @param InsightInterface $insight
     * @return bool
     */
    public function isEqual(InsightInterface $insight): bool
    {
        return $insight instanceof static
            && $this->getPluginName() === $insight->getPluginName()
            && $this->getDependencyPluginName() === $insight->getDependencyPluginName();
    }
}
