<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Velocity;

use Aternos\Codex\Minecraft\Analysis\Solution\Proxy\ProxyServerCheckSolution;
use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * Velocity cannot open a connection to a backend server, because the server is offline,
 * its address in 'velocity.toml' is wrong, or a firewall blocks the connection.
 *
 * Only these network errors are matched, other exceptions below the same line have different causes.
 */
class VelocityBackendUnreachableProblem extends VelocityBackendProblem
{
    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("proxy-backend-unreachable-problem", [
            "server-name" => $this->getServerName()
        ]);
    }

    /**
     * Matches the network error below the failed connection, which differs between Netty versions and transports, for example:
     * [12:00:00] [Netty epoll Worker #3/ERROR] [com.velocitypowered.proxy.connection.client.ConnectedPlayer]: [connected player] Steve (/203.0.113.7:51234): unable to connect to server lobby
     * io.netty.channel.AbstractChannel$AnnotatedConnectException: finishConnect(..) failed: Connection refused: /127.0.0.1:25566
     *
     * Or a server that does not answer, for example:
     * io.netty.channel.ConnectTimeoutException: connection timed out after 5000 ms: /10.0.0.5:25566
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return [
            "refused" => '/' . static::UNABLE_TO_CONNECT . '[^\n]*Connection refused/',
            "no-route" => '/' . static::UNABLE_TO_CONNECT . '[^\n]*No route to host/',
            "timeout" => '/' . static::UNABLE_TO_CONNECT . 'io\.netty\.channel\.ConnectTimeoutException: /',
            "unknown-host" => '/' . static::UNABLE_TO_CONNECT . 'java\.net\.UnknownHostException: /'
        ];
    }

    /**
     * @inheritDoc
     */
    protected function addSolutions(): void
    {
        $this->addSolution(new ProxyServerCheckSolution($this->getServerName(), "velocity.toml"));
    }
}
