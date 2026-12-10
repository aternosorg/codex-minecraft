<?php

namespace Aternos\Codex\Minecraft\Analysis\Solution\Proxy;

use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * Change a port in the proxy configuration to one that no other program uses.
 */
class ProxyPortChangeSolution extends ProxySolution
{
    protected string $filePath;
    protected int $port;

    /**
     * @param string $filePath The config file of the proxy, like `velocity.toml`
     * @param int $port The port that is already in use
     */
    public function __construct(string $filePath, int $port)
    {
        $this->filePath = $filePath;
        $this->port = $port;
    }

    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("proxy-port-change-solution", [
            "file-path" => $this->getFilePath(),
            "port" => $this->getPort()
        ]);
    }

    /**
     * @return string
     */
    public function getFilePath(): string
    {
        return $this->filePath;
    }

    /**
     * @return int
     */
    public function getPort(): int
    {
        return $this->port;
    }
}
