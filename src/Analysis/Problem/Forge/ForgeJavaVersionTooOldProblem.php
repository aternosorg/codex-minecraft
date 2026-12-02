<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Forge;

use Aternos\Codex\Minecraft\Analysis\Solution\General\JavaUpdateSolution;
use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * The server runs on a Java version that is too old for this Forge version, so Forge stops before it starts.
 * Forge 1.21 and newer check the Java version first and only log the error with its stack trace.
 *
 * Forge 1.17 and newer are started with an argument file (@libraries/.../unix_args.txt), which Java 8 cannot read.
 * Java 8 then only writes one line in the language of the system, and the required Java version
 * is derived from the Minecraft version in the name of the file.
 */
class ForgeJavaVersionTooOldProblem extends ForgeProblem
{
    protected int $requiredJavaVersion;
    protected int $currentJavaVersion;

    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("server-java-version-too-old-problem", [
            "java-version" => $this->getRequiredJavaVersion(),
            "current-java-version" => $this->getCurrentJavaVersion()
        ]);
    }

    /**
     * Matches the check of the Forge bootstrap:
     * Exception in thread "main" java.lang.IllegalStateException: Current Java is 17 but we require at least 21
     *
     * or the argument file that Java 8 takes for the name of the main class, the text around it depends on the language:
     * Error: Could not find or load main class @libraries.net.minecraftforge.forge.1.20.1-47.4.29.unix_args.txt
     * Fehler: Hauptklasse @libraries.net.minecraftforge.forge.1.20.1-47.4.29.unix_args.txt konnte nicht gefunden oder geladen werden
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return [
            'version-check' => '/IllegalStateException: Current Java is (?<current>\d+) but we require at least (?<required>\d+)/',
            'argument-file' => '/@libraries\.net\.minecraftforge\.forge\.(?<minecraftVersion>[0-9.]+)-[0-9.]+\.(?:unix|win)_args\.txt/'
        ];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        switch ($patternKey) {
            case 'version-check':
                $this->currentJavaVersion = intval($matches["current"]);
                $this->requiredJavaVersion = intval($matches["required"]);
                break;
            case 'argument-file':
                // only Java 8 cannot read argument files
                $this->currentJavaVersion = 8;
                $this->requiredJavaVersion = static::getRequiredJavaVersionForMinecraft($matches["minecraftVersion"]);
                break;
        }

        $this->addSolution(new JavaUpdateSolution($this->getRequiredJavaVersion()));
    }

    /**
     * Get the lowest Java version that a Minecraft version runs on, for the versions that Forge starts with an argument file
     *
     * @param string $minecraftVersion e.g. "1.20.1" or "26.3"
     * @return int e.g. 17
     */
    protected static function getRequiredJavaVersionForMinecraft(string $minecraftVersion): int
    {
        if (version_compare($minecraftVersion, "26", ">=")) {
            return 25;
        }
        if (version_compare($minecraftVersion, "1.20.5", ">=")) {
            return 21;
        }
        if (version_compare($minecraftVersion, "1.18", ">=")) {
            return 17;
        }
        return 16;
    }

    /**
     * @return int the lowest Java version that Forge runs on
     */
    public function getRequiredJavaVersion(): int
    {
        return $this->requiredJavaVersion;
    }

    /**
     * @return int the Java version of the server
     */
    public function getCurrentJavaVersion(): int
    {
        return $this->currentJavaVersion;
    }
}
