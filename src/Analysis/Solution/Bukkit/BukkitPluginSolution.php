<?php

namespace Aternos\Codex\Minecraft\Analysis\Solution\Bukkit;

abstract class BukkitPluginSolution extends BukkitSolution
{
    /**
     * @param string $pluginName
     */
    public function __construct(protected string $pluginName)
    {
    }

    /**
     * @return string
     */
    public function getPluginName(): string
    {
        return $this->pluginName;
    }

    /**
     * @param string $pluginName
     * @return $this
     */
    public function setPluginName(string $pluginName): static
    {
        $this->pluginName = $pluginName;
        return $this;
    }
}