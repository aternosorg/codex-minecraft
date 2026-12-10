<?php

namespace Aternos\Codex\Minecraft\Analysis\Information\Waterfall;

use Aternos\Codex\Minecraft\Analysis\Information\BungeeCord\BungeeCordVersionInformation;
use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * Replaces BungeeCordVersionInformation in the WaterfallAnalyser,
 * because Waterfall names itself in the startup line.
 */
class WaterfallVersionInformation extends BungeeCordVersionInformation
{
    /**
     * WaterfallVersionInformation constructor.
     */
    public function __construct()
    {
        $this->label = Translator::getInstance()->getTranslation("waterfall-version");
    }

    /**
     * Matches the version without the "git:Waterfall-Bootstrap:" prefix:
     * [14:51:07] [main/INFO]: Enabled Waterfall version git:Waterfall-Bootstrap:1.17-R0.1-SNAPSHOT:93773f9:448
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return ['/Enabled Waterfall version (?:git:Waterfall-(?:Bootstrap|Proxy):)?(?<version>\S+)/'];
    }
}
