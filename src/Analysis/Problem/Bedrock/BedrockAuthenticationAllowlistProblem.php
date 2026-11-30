<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Bedrock;

use Aternos\Codex\Minecraft\Analysis\Solution\Bedrock\BedrockAllowlistDisableSolution;
use Aternos\Codex\Minecraft\Analysis\Solution\Bedrock\BedrockAuthenticationEnableSolution;
use Aternos\Codex\Minecraft\Translator\Translator;

class BedrockAuthenticationAllowlistProblem extends BedrockProblem
{
    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("bedrock-authentication-allowlist-problem");
    }

    /**
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return ['/ ERROR\] Using an allowlist but without online authentication can be dangerous and is not allowed\./'];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        $this->addSolution(new BedrockAuthenticationEnableSolution());
        $this->addSolution(new BedrockAllowlistDisableSolution());
    }
}