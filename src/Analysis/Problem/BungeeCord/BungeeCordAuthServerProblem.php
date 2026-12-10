<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\BungeeCord;

use Aternos\Codex\Minecraft\Analysis\Solution\Vanilla\VanillaAuthServerSolution;
use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * The proxy could not check a joining player with the Mojang session server.
 *
 * BungeeCord logs this when the request to the session server fails or returns an error,
 * Waterfall logs the same text.
 */
class BungeeCordAuthServerProblem extends BungeeCordProblem
{
    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("auth-server-problem");
    }

    /**
     * Matches the error with any player name:
     * 12:01:15 [SEVERE] Error authenticating Steve with minecraft.net
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return ['/Error authenticating \S+ with minecraft\.net/'];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        $this->addSolution(new VanillaAuthServerSolution());
    }
}
