<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Vanilla;

use Aternos\Codex\Minecraft\Analysis\Solution\Vanilla\VanillaBlockRemoveSolution;
use Aternos\Codex\Minecraft\Analysis\Solution\Vanilla\VanillaWorldGenerateSolution;
use Aternos\Codex\Minecraft\Translator\Translator;

class VanillaTickingBlockEntityProblem extends VanillaProblem
{
    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("ticking-block-entity-problem");
    }

    /**
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return ['/Encountered an unexpected exception\n\s?net\.minecraft\.(?:util|crash)\.ReportedException: Ticking block entity/'];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        $this->addSolution(new VanillaWorldGenerateSolution());
        $this->addSolution(new VanillaBlockRemoveSolution());
    }
}