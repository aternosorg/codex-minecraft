<?php

namespace Aternos\Codex\Minecraft\Analysis\Solution\General;

use Aternos\Codex\Minecraft\Analysis\Solution\MinecraftSolution;
use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * Change to an older Java version, because the software does not run on newer ones.
 */
class JavaDowngradeSolution extends MinecraftSolution
{
    /**
     * @param string $version the Java version to change to, e.g. "8"
     */
    public function __construct(protected string $version)
    {
    }

    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("java-downgrade-solution", ["java-version" => $this->getVersion()]);
    }

    /**
     * @return string the Java version to change to
     */
    public function getVersion(): string
    {
        return $this->version;
    }
}
