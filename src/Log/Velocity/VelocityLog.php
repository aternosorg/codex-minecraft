<?php

namespace Aternos\Codex\Minecraft\Log\Velocity;

use Aternos\Codex\Detective\SinglePatternDetector;
use Aternos\Codex\Minecraft\Analyser\VelocityAnalyser;
use Aternos\Codex\Minecraft\Analysis\Information\Velocity\VelocityVersionInformation;
use Aternos\Codex\Minecraft\Log\MinecraftLog;

abstract class VelocityLog extends MinecraftLog
{
    protected static string $pattern = '/^(\[(?:[0-9]{2}:?){3}\] \[[^\/]+\/(\w+)\](?: \[[^\]]+\])?:).*$/';
    protected static string $prefixPattern = '\[(?:[0-9]{2}:?){3}\] \[[^\/]+\/\w+\](?: \[[^\]]+\])?:\s+';
    protected static ?string $versionInformationClass = VelocityVersionInformation::class;

    /**
     * @return VelocityAnalyser
     */
    public static function getDefaultAnalyser(): VelocityAnalyser
    {
        return new VelocityAnalyser();
    }

    /**
     * @inheritDoc
     */
    public static function getDetectors(): array
    {
        return [
            (new SinglePatternDetector())->setPattern('/^' . static::$prefixPattern . 'Booting up Velocity [0-9.]+/m')
        ];
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return "Velocity";
    }

}
