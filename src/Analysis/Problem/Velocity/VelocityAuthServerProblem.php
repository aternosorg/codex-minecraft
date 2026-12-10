<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Velocity;

use Aternos\Codex\Minecraft\Analysis\Solution\Vanilla\VanillaAuthServerSolution;
use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * The proxy could not check a joining player with the Mojang session server.
 *
 * Velocity logs "Unable to authenticate player" only when the request to the session server fails,
 * so the line is matched without looking at the exception below it.
 * An unexpected status code from the session server means the same for the player.
 */
class VelocityAuthServerProblem extends VelocityProblem
{
    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("auth-server-problem");
    }

    /**
     * Matches the failed request and an unexpected status code:
     * [12:01:15] [HttpClient-1-Worker-0/ERROR] [com.velocitypowered.proxy.connection.client.InitialLoginSessionHandler]: Unable to authenticate player
     * [12:03:40] [HttpClient-1-Worker-1/ERROR] [com.velocitypowered.proxy.connection.client.InitialLoginSessionHandler]: Got an unexpected error code 503 whilst contacting Mojang to log in Steve (203.0.113.7)
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return [
            '/Unable to authenticate player$/m',
            '/Got an unexpected error code \d+ whilst contacting Mojang to log in /'
        ];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        $this->addSolution(new VanillaAuthServerSolution());
    }
}
