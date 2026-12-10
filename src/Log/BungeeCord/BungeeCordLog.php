<?php

namespace Aternos\Codex\Minecraft\Log\BungeeCord;

use Aternos\Codex\Detective\SinglePatternDetector;
use Aternos\Codex\Minecraft\Analyser\BungeeCordAnalyser;
use Aternos\Codex\Minecraft\Analysis\Information\BungeeCord\BungeeCordVersionInformation;
use Aternos\Codex\Minecraft\Log\MinecraftLog;
use Aternos\Codex\Minecraft\Log\Type\ProxyLogTypeInterface;

abstract class BungeeCordLog extends MinecraftLog implements ProxyLogTypeInterface
{
    protected static string $pattern = '/^((?:[0-9]{2}:?){3} \[(\w+)\]).*$/';
    protected static string $prefixPattern = '(?:[0-9]{2}:?){3} \[\w+\] ';
    protected static ?string $versionInformationClass = BungeeCordVersionInformation::class;

    /**
     * @return BungeeCordAnalyser
     */
    public static function getDefaultAnalyser(): BungeeCordAnalyser
    {
        return new BungeeCordAnalyser();
    }

    /**
     * @inheritDoc
     */
    public static function getDetectors(): array
    {
        return [
            (new SinglePatternDetector())->setPattern('/^' . static::$prefixPattern . 'Enabled BungeeCord version [^ ]+$/m')
        ];
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return "BungeeCord";
    }
}
