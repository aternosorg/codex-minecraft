<?php

namespace Aternos\Codex\Minecraft\Analysis\Solution\General;

use Aternos\Codex\Minecraft\Analysis\Solution\MinecraftSolution;
use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * Set a setting in a configuration file to a specific value.
 * Works for any software, because the file and the setting are part of the message.
 */
class ConfigSettingSetSolution extends MinecraftSolution
{
    protected string $filePath;
    protected string $setting;
    protected string $value;

    /**
     * @param string $filePath The config file, relative to the server root, like `velocity.toml`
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
        return Translator::getInstance()->getTranslation("config-setting-set-solution", [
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
