<?php

namespace Aternos\Codex\Minecraft\Analysis\Solution\Proxy;

use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * Set a setting in a configuration file of a backend server behind the proxy.
 */
class ProxyBackendSettingSetSolution extends ProxySolution
{
    protected string $serverName;
    protected string $filePath;
    protected string $setting;
    protected string $value;

    /**
     * @param string $serverName The name of the backend server in the proxy configuration, like `lobby`
     * @param string $filePath The config file, relative to the root of the backend server, like `config/paper-global.yml`
     * @param string $setting The name of the setting, like `proxies.velocity.enabled`
     * @param string $value The value to set, like `true`
     */
    public function __construct(string $serverName, string $filePath, string $setting, string $value)
    {
        $this->serverName = $serverName;
        $this->filePath = $filePath;
        $this->setting = $setting;
        $this->value = $value;
    }

    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("proxy-backend-setting-set-solution", [
            "server-name" => $this->getServerName(),
            "file-path" => $this->getFilePath(),
            "setting" => $this->getSetting(),
            "value" => $this->getValue()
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

    /**
     * @return string
     */
    public function getSetting(): string
    {
        return $this->setting;
    }

    /**
     * @return string
     */
    public function getValue(): string
    {
        return $this->value;
    }
}
