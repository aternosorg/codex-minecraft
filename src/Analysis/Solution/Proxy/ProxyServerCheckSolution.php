<?php

namespace Aternos\Codex\Minecraft\Analysis\Solution\Proxy;

use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * Check that a backend server is running and that the proxy configuration has its correct address.
 */
class ProxyServerCheckSolution extends ProxySolution
{
    protected string $serverName;
    protected string $filePath;

    /**
     * @param string $serverName The name of the backend server in the proxy configuration, like `lobby`
     * @param string $filePath The config file of the proxy that contains the address, like `velocity.toml`
     */
    public function __construct(string $serverName, string $filePath)
    {
        $this->serverName = $serverName;
        $this->filePath = $filePath;
    }

    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("proxy-server-check-solution", [
            "server-name" => $this->getServerName(),
            "file-path" => $this->getFilePath()
        ]);
    }

    /**
     * @return string
     */
    public function getServerName(): string
    {
        return $this->serverName;
    }

    /**
     * @return string
     */
    public function getFilePath(): string
    {
        return $this->filePath;
    }
}
