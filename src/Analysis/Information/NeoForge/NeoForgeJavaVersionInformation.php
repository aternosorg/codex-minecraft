<?php

namespace Aternos\Codex\Minecraft\Analysis\Information\NeoForge;

use Aternos\Codex\Minecraft\Log\NeoForge\NeoForgeLog;
use Aternos\Codex\Minecraft\Translator\Translator;

class NeoForgeJavaVersionInformation extends NeoForgeInformation
{
    public function __construct()
    {
        $this->label = Translator::getInstance()->getTranslation("java-version");
    }

    /**
     * Matches the Java version in the start line of ModLauncher, see NeoForgeLog::MODLAUNCHER_JAVA_VERSION:
     * [12:00:00] [main/INFO] [cpw.mods.modlauncher.Launcher/]: ModLauncher 11.0.5+main.4b4f3a7c starting: java version 21.0.7 by Eclipse Adoptium
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return ['/\[[^\]]+\]: ' . NeoForgeLog::MODLAUNCHER_JAVA_VERSION . '/'];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        $this->value = $matches["version"];
    }
}
