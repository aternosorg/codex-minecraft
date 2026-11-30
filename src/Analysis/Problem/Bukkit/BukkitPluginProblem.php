<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Bukkit;

use Aternos\Codex\Analysis\InsightInterface;
use Aternos\Codex\Minecraft\Analysis\Solution\Bukkit\BukkitPluginInstallDifferentVersionSolution;
use Aternos\Codex\Minecraft\Analysis\Solution\Bukkit\BukkitPluginRemoveSolution;

/**
 * Represents a problem with a Bukkit plugin and provides:
 *  - The plugin name {@see BukkitPluginProblem::getPluginName()}
 *  - {@link BukkitPluginInstallDifferentVersionSolution} and {@link BukkitPluginRemoveSolution}
 *  - Utility function to correct the plugin path {@see BukkitPluginProblem::correctPluginPath()}
 *  - Utility function to extract the plugin name (without the file extension) from a plugin path {@see BukkitPluginProblem::extractPluginName()}
 *  - Utility function to extract the file name (with the file extension) from a plugin path {@see BukkitPluginProblem::extractPluginFileName()}
 */
abstract class BukkitPluginProblem extends BukkitProblem
{
    /**
     * Regex fragment for a plugin name as it appears in the log, like `WorldEdit`, `Multiverse-Core` or `mclo.gs`.
     *
     * Bukkit allows `[A-Za-z0-9 _.-]` in the name in plugin.yml and replaces spaces with underscores,
     * so this matches every name of a plugin.yml plugin exactly.
     * Paper allows the same characters in paper-plugin.yml but keeps the spaces,
     * so names of Paper plugins that contain a space are not matched completely.
     * Where the name is quoted in the log, `[^']+` up to the quote is still the better choice.
     */
    public const string PLUGIN_NAME = '[\w.-]+';

    protected string $pluginName;

    /**
     * @return string
     */
    public function getPluginName(): string
    {
        return $this->pluginName;
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        $this->pluginName = $this->extractPluginName($matches[1]);

        $this->addSolution(new BukkitPluginInstallDifferentVersionSolution($this->getPluginName()));
        $this->addSolution(new BukkitPluginRemoveSolution($this->getPluginName()));
    }

    /**
     * @param InsightInterface $insight
     * @return bool
     */
    public function isEqual(InsightInterface $insight): bool
    {
        return $insight instanceof static
            && $this->getPluginName() === $insight->getPluginName();
    }

    /**
     * Corrects the plugin path by removing the ".paper-remapped" part
     *
     * @param string $pluginPath
     * @return string
     */
    protected function correctPluginPath(string $pluginPath): string
    {
        return str_replace("plugins/.paper-remapped", "plugins", $pluginPath);
    }

    /**
     * Extracts the plugin name without the .jar file extension from a plugin path
     *
     * @param string $pluginPath Can be a path to a plugin file or a plugin name
     * @return string
     */
    protected function extractPluginName(string $pluginPath): string
    {
        $fileName = $this->extractPluginFileName($pluginPath);
        // plugin names can contain a . (dot)
        // when using pathinfo($pluginPath, PATHINFO_FILENAME) on a plugin name with a ., the wrong plugin name would be returned.
        // since the file extension of a plugin is always .jar, we can simply remove it to get the plugin name from the file name.
        if (str_ends_with($fileName, ".jar")) {
            $fileName = substr($fileName, 0, -4);
        }
        return $fileName;
    }

    /**
     * Extracts the plugin file name including the file extension (usually .jar) from a plugin path
     *
     * @param string $pluginPath
     * @return string
     */
    protected function extractPluginFileName(string $pluginPath): string
    {
        return pathinfo($pluginPath, PATHINFO_BASENAME);
    }
}
