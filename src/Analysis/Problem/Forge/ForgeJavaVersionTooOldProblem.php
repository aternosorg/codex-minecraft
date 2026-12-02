<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Forge;

use Aternos\Codex\Minecraft\Analysis\Solution\General\JavaUpdateSolution;
use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * The server runs on a Java version that is too old for this Forge version, so Forge stops before it starts.
 * Forge 1.21 and newer check the Java version first and only log the error with its stack trace.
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
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return ['/IllegalStateException: Current Java is (?<current>\d+) but we require at least (?<required>\d+)/'];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        $this->currentJavaVersion = intval($matches["current"]);
        $this->requiredJavaVersion = intval($matches["required"]);

        $this->addSolution(new JavaUpdateSolution($this->getRequiredJavaVersion()));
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
