<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Velocity;

use Aternos\Codex\Minecraft\Analysis\Solution\Proxy\ProxyBackendSettingSetSolution;
use Aternos\Codex\Minecraft\Analysis\Solution\Velocity\VelocitySecretCopySolution;
use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * Velocity uses modern forwarding, but the backend server did not ask for the player info,
 * so Velocity stops the connection.
 *
 * The solutions are for Paper 1.19 and newer, which is the most common backend.
 * Older Paper versions use 'settings.velocity-support' in 'paper.yml',
 * and Fabric or Forge servers need a mod for Velocity forwarding.
 */
class VelocityBackendForwardingMissingProblem extends VelocityForwardingProblem
{
    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("velocity-backend-forwarding-missing-problem", [
            "server-name" => $this->getServerName()
        ]);
    }

    /**
     * Matches the kick reason that Velocity creates itself, for example:
     * [12:00:00] [Netty epoll Worker #2/ERROR] [com.velocitypowered.proxy.connection.client.ConnectedPlayer]: [connected player] Steve (/203.0.113.7:51234): disconnected while connecting to lobby: Your server did not send a forwarding request to the proxy. Make sure the server is configured for Velocity forwarding.
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return ['/' . static::DISCONNECTED_WHILE_CONNECTING . 'Your server did not send a forwarding request to the proxy\./'];
    }

    /**
     * @inheritDoc
     */
    protected function addSolutions(): void
    {
        $this->addSolution(new ProxyBackendSettingSetSolution($this->getServerName(), "config/paper-global.yml", "proxies.velocity.enabled", "true"));
        $this->addSolution(new VelocitySecretCopySolution($this->getServerName()));
    }
}
