<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Vanilla;

use Aternos\Codex\Analysis\InsightInterface;
use Aternos\Codex\Minecraft\Analysis\Solution\Vanilla\VanillaEulaAcceptSolution;
use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * The Minecraft EULA is not accepted in eula.txt, so the server stops right after the start.
 *
 * The message comes from Vanilla, so it is the same on all server software.
 */
class VanillaEulaNotAcceptedProblem extends VanillaProblem
{
    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("eula-not-accepted-problem");
    }

    /**
     * Matches the message the server logs before it stops, for example:
     * You need to agree to the EULA in order to run the server. Go to eula.txt for more info.
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return ['/You need to agree to the EULA in order to run the server\. Go to eula\.txt for more info\./'];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        $this->addSolution(new VanillaEulaAcceptSolution());
    }

    /**
     * @param InsightInterface $insight
     * @return bool
     */
    public function isEqual(InsightInterface $insight): bool
    {
        return $insight instanceof static;
    }
}
