<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Paper;

use Aternos\Codex\Minecraft\Analysis\Solution\Paper\PaperVersionDowngradeSolution;
use Aternos\Codex\Minecraft\Analysis\Solution\Vanilla\VanillaWorldGenerateSolution;
use Aternos\Codex\Minecraft\Translator\Translator;

class PaperVersionDowngradeProblem extends PaperProblem
{
    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("version-downgrade-problem");
    }

    /**
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return ['/java\.lang\.RuntimeException: Server attempted to load chunk saved with newer version of minecraft! \d+ > \d+/'];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        $this->addSolution(new PaperVersionDowngradeSolution());
        $this->addSolution(new VanillaWorldGenerateSolution());
    }
}