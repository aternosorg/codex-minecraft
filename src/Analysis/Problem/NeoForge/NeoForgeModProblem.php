<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\NeoForge;

use Aternos\Codex\Analysis\InsightInterface;

/**
 * A problem that NeoForge reports for a certain mod.
 */
abstract class NeoForgeModProblem extends NeoForgeProblem
{
    protected string $modName;

    /**
     * @return string the name of the mod, or its ID if NeoForge only logs the ID
     */
    public function getModName(): string
    {
        return $this->modName;
    }

    /**
     * @inheritDoc
     */
    public function isEqual(InsightInterface $insight): bool
    {
        return parent::isEqual($insight)
            && $insight instanceof static
            && $this->getModName() === $insight->getModName();
    }
}
