<?php

namespace Aternos\Codex\Minecraft\Analysis\Solution\Proxy;

use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * Set a setting in the configuration file of the proxy to a specific value.
 */
class ProxyConfigSettingSetSolution extends ProxySolution
{
    protected string $filePath;
    protected string $setting;
    protected string $value;

    /**
     * @param string $filePath The config file of the proxy, like `velocity.toml`
     * @param string $setting The name of the setting, like `bind`
     * @param string $value The value to set, like `0.0.0.0:25577`
     */
    public function __construct(string $filePath, string $setting, string $value)
    {
        $this->filePath = $filePath;
        $this->setting = $setting;
        $this->value = $value;
    }

    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("proxy-config-setting-set-solution", [
            "file-path" => $this->getFilePath(),
            "setting" => $this->getSetting(),
            "value" => $this->getValue()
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
