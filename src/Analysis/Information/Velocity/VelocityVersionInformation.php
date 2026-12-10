<?php

namespace Aternos\Codex\Minecraft\Analysis\Information\Velocity;

use Aternos\Codex\Minecraft\Translator\Translator;

class VelocityVersionInformation extends VelocityInformation
{
    /**
     * VelocityVersionInformation constructor.
     */
    public function __construct()
    {
        $this->label = Translator::getInstance()->getTranslation("velocity-version");
    }

    /**
     * Matches the version with an optional build suffix, without the trailing dots:
     * [11:38:16] [main/INFO] [com.velocitypowered.proxy.VelocityServer]: Booting up Velocity 3.3.0-SNAPSHOT (git-53923ed8-b351)...
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return ['/Booting up Velocity (?<version>[^\n]+?)\.\.\.$/m'];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        $this->value = $matches["version"];
    }
}
