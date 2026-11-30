<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Vanilla;

use Aternos\Codex\Minecraft\Analysis\Solution\Vanilla\VanillaWorldGenerateSolution;
use Aternos\Codex\Minecraft\Translator\Translator;

class VanillaOverworldSettingsMissingProblem extends VanillaProblem
{
    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("overworld-settings-missing-problem");
    }

    /**
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return ['/java\.util\.concurrent\.ExecutionException: .+ Overworld settings missing/'];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        $this->addSolution(new VanillaWorldGenerateSolution());
    }
}