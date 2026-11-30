<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Paper;

use Aternos\Codex\Analysis\InsightInterface;
use Aternos\Codex\Minecraft\Analysis\Solution\Bukkit\BukkitPluginInstallDifferentVersionSolution;
use Aternos\Codex\Minecraft\Analysis\Solution\Bukkit\BukkitPluginRemoveSolution;
use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * A listener of a plugin references an event parameter class that does not exist at runtime
 * (for example because an API dependency is missing or the plugin was built against a different API version).
 * Paper skips the listener and continues with the plugin.
 */
class PaperEventListenerMissingClassProblem extends PaperProblem
{
    protected string $listener;
    protected string $missingClass;
    protected string $pluginName;

    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("event-listener-missing-class-problem", [
            "plugin-name" => $this->pluginName,
            "listener" => $this->listener,
            "missing-class" => $this->missingClass,
        ]);
    }

    /**
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return [
            '/\[([^\]]+)\] Failed to register events for (?:class )?(\S+) because (\S+) does not exist\./',
        ];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        $this->pluginName = $matches[1];
        $this->listener = $matches[2];
        $this->missingClass = $matches[3];

        $this->addSolution(new BukkitPluginInstallDifferentVersionSolution($this->pluginName));
        $this->addSolution(new BukkitPluginRemoveSolution($this->pluginName));
    }

    /**
     * @return string
     */
    public function getPluginName(): string
    {
        return $this->pluginName;
    }

    /**
     * @return string
     */
    public function getListener(): string
    {
        return $this->listener;
    }

    /**
     * @return string
     */
    public function getMissingClass(): string
    {
        return $this->missingClass;
    }

    /**
     * @param InsightInterface $insight
     * @return bool
     */
    public function isEqual(InsightInterface $insight): bool
    {
        return $insight instanceof static
            && $this->getPluginName() === $insight->getPluginName()
            && $this->getListener() === $insight->getListener()
            && $this->getMissingClass() === $insight->getMissingClass();
    }
}
