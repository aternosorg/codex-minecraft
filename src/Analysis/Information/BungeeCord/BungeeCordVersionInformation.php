<?php

namespace Aternos\Codex\Minecraft\Analysis\Information\BungeeCord;

use Aternos\Codex\Minecraft\Translator\Translator;

class BungeeCordVersionInformation extends BungeeCordInformation
{
    /**
     * BungeeCordVersionInformation constructor.
     */
    public function __construct()
    {
        $this->label = Translator::getInstance()->getTranslation("bungeecord-version");
    }

    /**
     * Matches the version without the "git:BungeeCord-Bootstrap:" prefix:
     * 14:24:22 [INFO] Enabled BungeeCord version git:BungeeCord-Bootstrap:1.17-R0.1-SNAPSHOT:bda1605:1598
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return ['/Enabled BungeeCord version (?:git:BungeeCord-(?:Bootstrap|Proxy):)?(?<version>\S+)/'];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        $this->value = $matches["version"];
    }
}
