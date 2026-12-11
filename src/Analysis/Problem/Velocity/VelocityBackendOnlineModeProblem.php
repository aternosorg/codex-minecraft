<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Velocity;

use Aternos\Codex\Minecraft\Analysis\Solution\Proxy\ProxyBackendSettingSetSolution;
use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * The backend server is in online mode and asks Velocity to encrypt the connection,
 * which a proxy cannot do, so Velocity stops the connection.
 * Behind a proxy, the proxy authenticates the players and the servers have to be in offline mode.
 */
class VelocityBackendOnlineModeProblem extends VelocityBackendProblem
{
    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("proxy-backend-online-mode-problem", [
            "server-name" => $this->getServerName()
        ]);
    }

    /**
     * Matches the exception below the failed connection, for example:
     * [12:00:00] [Netty epoll Worker #3/ERROR] [com.velocitypowered.proxy.connection.client.ConnectedPlayer]: [connected player] Steve (/203.0.113.7:51234): unable to connect to server lobby
     * java.lang.IllegalStateException: Backend server is online-mode!
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return ['/' . static::UNABLE_TO_CONNECT . '[^\n]*Backend server is online-mode!/'];
    }

    /**
     * @inheritDoc
     */
    protected function addSolutions(): void
    {
        $this->addSolution(new ProxyBackendSettingSetSolution($this->getServerName(), "server.properties", "online-mode", "false"));
    }
}
