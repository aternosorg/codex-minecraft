<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Velocity;

use Aternos\Codex\Minecraft\Analysis\Solution\General\ConfigSettingSetSolution;
use Aternos\Codex\Minecraft\Analysis\Solution\Velocity\VelocitySecretCopySolution;
use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * The backend server expects Velocity forwarding, but Velocity does not use the forwarding mode 'modern',
 * so it does not answer the request of the server for the player info and the server stops the connection.
 *
 * The secret is part of the solutions, because a proxy that never used modern forwarding
 * usually has a different secret than the server, which would only lead to the next kick.
 */
class VelocityModernForwardingDisabledProblem extends VelocityForwardingProblem
{
    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("velocity-modern-forwarding-disabled-problem", [
            "server-name" => $this->getServerName()
        ]);
    }

    /**
     * Matches the kick reason of Paper, for example:
     * [12:00:00] [Netty epoll Worker #3/ERROR] [com.velocitypowered.proxy.connection.client.ConnectedPlayer]: [connected player] Steve (/203.0.113.7:51234): disconnected while connecting to lobby: This server requires you to connect with Velocity.
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return ['/' . static::DISCONNECTED_WHILE_CONNECTING . 'This server requires you to connect with Velocity\./'];
    }

    /**
     * @inheritDoc
     */
    protected function addSolutions(): void
    {
        $this->addSolution(new ConfigSettingSetSolution("velocity.toml", "player-info-forwarding-mode", "modern"));
        $this->addSolution(new VelocitySecretCopySolution($this->getServerName()));
    }
}
