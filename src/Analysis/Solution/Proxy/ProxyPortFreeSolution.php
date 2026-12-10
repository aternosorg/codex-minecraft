<?php

namespace Aternos\Codex\Minecraft\Analysis\Solution\Proxy;

use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * Stop the other program that uses the port of the proxy, often a second instance of the proxy itself.
 */
class ProxyPortFreeSolution extends ProxySolution
{
    protected int $port;

    /**
     * @param int $port The port that is already in use
     */
    public function __construct(int $port)
    {
        $this->port = $port;
    }

    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("proxy-port-free-solution", [
            "port" => $this->getPort()
        ]);
    }

    /**
     * @return int
     */
    public function getPort(): int
    {
        return $this->port;
    }
}
