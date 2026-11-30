<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Bukkit;

use Aternos\Codex\Analysis\InsightInterface;
use Aternos\Codex\Minecraft\Analysis\Solution\Bukkit\BukkitPluginInstallDifferentVersionSolution;
use Aternos\Codex\Minecraft\Analysis\Solution\Bukkit\BukkitPluginInstallSolution;
use Aternos\Codex\Minecraft\Analysis\Solution\File\FileDeleteSolution;
use Aternos\Codex\Minecraft\Translator\Translator;

class BukkitPluginDependenciesProblem extends BukkitPluginFileProblem
{
    /**
     * @var string[]
     */
    protected array $dependencyPluginNames = [];

    /**
     * get a list of missing dependencies
     * @return string[]
     */
    public function getDependencyPlugins(): array
    {
        return $this->dependencyPluginNames;
    }

    /**
     * @return string
     */
    public function getDependencyPluginNames(): string
    {
        $result = [];
        foreach ($this->dependencyPluginNames as $name) {
            $result[] = "'" . $name . "'";
        }
        return implode(", ", $result);
    }

    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        if (count($this->getDependencyPlugins()) === 1) {
            return Translator::getInstance()->getTranslation("plugin-dependency-problem", [
                "plugin-name" => $this->getPluginName(),
                "dependency-plugin-name" => $this->getDependencyPlugins()[0]
            ]);
        }

        return Translator::getInstance()->getTranslation("plugin-dependencies-problem", [
            "plugin-name" => $this->getPluginName(),
            "dependency-plugin-names" => $this->getDependencyPluginNames()
        ]);
    }

    /**
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return [
            '/Could not load \'(plugins[\/\\\\][^\']+\.jar)\' in (?:folder )?\'([^\']+)\''
            . '\norg\.bukkit\.plugin\.UnknownDependencyException: Unknown\/missing dependency plugins: \[(' . static::PLUGIN_NAME . '(?:, ' . static::PLUGIN_NAME . ')*)\](?:\. Please download and install these plugins to run \'([^\']+)\')?/'
        ];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        // the plugin name is only logged with the "Please download and install ..." suffix
        if (isset($matches[4])) {
            $this->pluginName = $matches[4];
            $this->pluginFilePath = $this->correctPluginPath($matches[1]);
            $this->addSolution(new BukkitPluginInstallDifferentVersionSolution($this->getPluginName()));
            $this->addSolution(new FileDeleteSolution($this->getPluginFilePath()));
        } else {
            parent::setMatches($matches, $patternKey);
        }

        $this->dependencyPluginNames = preg_split("/, ?/", $matches[3]);
        foreach ($this->dependencyPluginNames as $name) {
            $this->addSolution(new BukkitPluginInstallSolution($name));
        }
    }

    /**
     * @param InsightInterface $insight
     * @return bool
     */
    public function isEqual(InsightInterface $insight): bool
    {
        if (!($insight instanceof static)) {
            return false;
        }

        if ($this->getPluginName() !== $insight->getPluginName()) {
            return false;
        }

        $dependencies = $insight->getDependencyPlugins();
        sort($dependencies);
        $ownDependencies = $this->getDependencyPlugins();
        sort($ownDependencies);
        return $dependencies === $ownDependencies;
    }
}
