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
     * Matches the error that stops the server:
     * [23:44:28] [Server thread/ERROR]: Encountered an unexpected exception
     * net.minecraft.ReportedException: Ticking block entity
     *
     * The name of the exception depends on the version and the mappings of the software, for example
     * net.minecraft.util.ReportedException or net.minecraft.crash.ReportedException before Minecraft 1.17,
     * so only the text after it is fixed.
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return ['/Encountered an unexpected exception\n\s?\S+: Ticking block entity/'];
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