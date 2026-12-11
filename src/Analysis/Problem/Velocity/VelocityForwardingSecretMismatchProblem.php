<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Velocity;

use Aternos\Codex\Minecraft\Analysis\Solution\Velocity\VelocitySecretCopySolution;
use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * Velocity and the backend server both use modern forwarding, but with different secrets,
 * so the server cannot verify the signature of the player info and stops the connection.
 */
class VelocityForwardingSecretMismatchProblem extends VelocityForwardingProblem
{
    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("velocity-forwarding-secret-mismatch-problem", [
            "server-name" => $this->getServerName()
        ]);
    }

    /**
     * Matches the kick reason of Paper, which has no period at the end, for example:
     * [12:00:00] [Netty epoll Worker #3/ERROR] [com.velocitypowered.proxy.connection.client.ConnectedPlayer]: [connected player] Steve (/203.0.113.7:51234): disconnected while connecting to lobby: Unable to verify player details
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return ['/' . static::DISCONNECTED_WHILE_CONNECTING . 'Unable to verify player details/'];
    }

    /**
     * @inheritDoc
     */
    protected function addSolutions(): void
    {
        $this->addSolution(new VelocitySecretCopySolution($this->getServerName()));
    }
}
