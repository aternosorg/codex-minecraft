<?php

namespace Aternos\Codex\Minecraft\Log\NeoForge;

use Aternos\Codex\Analyser\AnalyserInterface;
use Aternos\Codex\Detective\SinglePatternDetector;
use Aternos\Codex\Minecraft\Analyser\NeoForgeAnalyser;
use Aternos\Codex\Minecraft\Log\Forge\ForgeLog;
use Aternos\Codex\Minecraft\Log\Vanilla\VanillaLog;
use Aternos\Codex\Minecraft\Parser\ModLoaderParser;
use Aternos\Codex\Minecraft\Parser\Parser;
use Aternos\Codex\Parser\ParserInterface;
use Aternos\Codex\Parser\PatternParser;

abstract class NeoForgeLog extends VanillaLog
{
    /**
     * Matches the start line of FancyModLoader up to the side, which is CLIENT or DEDICATED_SERVER.
     * It is logged since NeoForge 1.21.9, which no longer uses ModLauncher, and before the mods are loaded:
     *   [23Dez.2026 11:46:59.553] [main/INFO] [net.neoforged.fml.loading.FMLLoader/]: Starting FancyModLoader version 12.0.17 (DEDICATED_SERVER in PROD)
     *   [23:15:17] [main] [net.neoforged.fml.loading.FMLLoader/INFO]: Starting FancyModLoader version 12.0.12 (CLIENT in PROD)
     */
    protected const string FANCY_MOD_LOADER_START = ForgeLog::MAIN_INFO_PREFIX . 'Starting FancyModLoader version \S+ \(';

    /**
     * Same entry format as Forge, see ForgeLog::$pattern.
     */
    protected static string $pattern = '/^(\[(?:\S+ )?(?:[0-9]{2}:?){3}(?:\.[0-9]+)?\] (?:\[[^\]\/]+\] )?\[[^\]]+\/(\w+)\](?: \[([^\]]+)\])?:).*$/';

    /**
     * @inheritDoc
     */
    public static function getDetectors(): array
    {
        return array_merge(parent::getDetectors(), [
            (new SinglePatternDetector())->setPattern('/NeoForge mod loading/'),
            (new SinglePatternDetector())->setPattern('/' . ForgeLog::MAIN_INFO_PREFIX . 'ModLauncher running: .*--fml\.neoForgeVersion/m')
        ]);
    }

    /**
     * @return AnalyserInterface
     */
    public static function getDefaultAnalyser(): AnalyserInterface
    {
        return new NeoForgeAnalyser();
    }

    /**
     * @return ParserInterface
     */
    public static function getDefaultParser(): ParserInterface
    {
        return (new ModLoaderParser())
            ->setPattern(static::$pattern)
            ->setMatches([Parser::PREFIX, PatternParser::LEVEL, ModLoaderParser::CHANNEL]);
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return "NeoForge";
    }
}