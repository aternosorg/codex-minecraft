<?php

namespace Aternos\Codex\Minecraft\Analysis\Information\Forge;

use Aternos\Codex\Minecraft\Log\Forge\ForgeLog;
use Aternos\Codex\Minecraft\Translator\Translator;

class ForgeJavaVersionInformation extends ForgeInformation
{
    public function __construct()
    {
        $this->label = Translator::getInstance()->getTranslation("java-version");
    }

    /**
     * Matches the Java version that Forge logs on startup.
     *
     * Forge 1.13 and newer log it in the start line of ModLauncher, see ForgeLog::MODLAUNCHER_JAVA_VERSION:
     * [12:00:00] [main/INFO] [cpw.mods.modlauncher.Launcher/MODLAUNCHER]: ModLauncher 8.1.3+8.1.3+main-8.1.x.c94d18ec starting: java version 1.8.0_514 by Temurin
     *
     * Forge 1.12.2 and older log it in the first lines of FML, with and without a slash after the channel:
     * [12:00:00] [main/INFO] [FML]: Java is OpenJDK 64-Bit Server VM, version 1.8.0_514, running on Linux:amd64:6.12.115+deb13.1-amd64, installed at /opt/java/openjdk/jre
     * [12:00:00] [main/INFO] [FML/]: Java is OpenJDK 64-Bit Server VM, version 1.8.0_514, running on Linux:amd64:6.12.113+deb13-amd64, installed at /opt/java/openjdk/jre
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return [
            '/\[[^\]]+\]: ' . ForgeLog::MODLAUNCHER_JAVA_VERSION . '/',
            '/\[[^\]]+\]: Java is [^,]+, version (?<version>[0-9._]+), running on /'
        ];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        $this->value = $matches["version"];
    }
}
