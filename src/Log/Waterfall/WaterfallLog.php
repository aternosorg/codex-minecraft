<?php

namespace Aternos\Codex\Minecraft\Log\Waterfall;

use Aternos\Codex\Detective\SinglePatternDetector;
use Aternos\Codex\Minecraft\Analyser\WaterfallAnalyser;
use Aternos\Codex\Minecraft\Analysis\Information\Waterfall\WaterfallVersionInformation;
use Aternos\Codex\Minecraft\Log\BungeeCord\BungeeCordLog;

abstract class WaterfallLog extends BungeeCordLog
{
    protected static string $pattern = '/^(\[(?:[0-9]{2}:?){3}\] \[[^\/]+\/(\w+)\]:).*$/';
    protected static string $prefixPattern = '\[(?:[0-9]{2}:?){3}\] \[[^\/]+\/\w+\]: ';
    protected static ?string $versionInformationClass = WaterfallVersionInformation::class;

    /**
     * @return WaterfallAnalyser
     */
    public static function getDefaultAnalyser(): WaterfallAnalyser
    {
        return new WaterfallAnalyser();
    }

    /**
     * @inheritDoc
     */
    public static function getDetectors(): array
    {
        return [
            (new SinglePatternDetector())->setPattern('/^' . static::$prefixPattern . 'Enabled Waterfall version [^ ]+$/m')
        ];
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return "Waterfall";
    }
}
