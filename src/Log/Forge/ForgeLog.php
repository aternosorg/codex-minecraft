<?php

namespace Aternos\Codex\Minecraft\Log\Forge;

use Aternos\Codex\Analyser\AnalyserInterface;
use Aternos\Codex\Detective\WeightedSinglePatternDetector;
use Aternos\Codex\Minecraft\Analyser\ForgeAnalyser;
use Aternos\Codex\Minecraft\Log\Vanilla\VanillaLog;
use Aternos\Codex\Minecraft\Parser\ModLoaderParser;
use Aternos\Codex\Minecraft\Parser\Parser;
use Aternos\Codex\Parser\ParserInterface;
use Aternos\Codex\Parser\PatternParser;

abstract class ForgeLog extends VanillaLog
{
    /**
     * Start of an INFO line from the main thread, used by the Forge and NeoForge detectors.
     * Usually the level is in the thread bracket, in newer versions followed by the logger:
     *   [12:00:00] [main/INFO]:
     *   [12:00:00] [main/INFO] [cpw.mods.modlauncher.Launcher/]:
     * The Modrinth App writes the thread and the logger in separate brackets, with the level after the logger:
     *   [18:43:19] [main] [cpw.mods.modlauncher.Launcher/INFO]:
     */
    public const string MAIN_INFO_PREFIX = '^\[[^\]]+\] \[main(?:\/INFO\](?: \[[^\]]+\])?|\] \[[^\]]+\/INFO\]): ';

    /**
     * Matches the Java version in the start line of ModLauncher, which is used by Forge since 1.13 and by NeoForge.
     * The version of ModLauncher is optional and can contain "-" and "+", the part "by <vendor>" is missing in old versions:
     *   [12:00:00] [main/INFO] [cpw.mods.modlauncher.Launcher/MODLAUNCHER]: ModLauncher 8.1.3+8.1.3+main-8.1.x.c94d18ec starting: java version 1.8.0_514 by Temurin
     *   [12:00:00] [main/INFO] [cpw.mods.modlauncher.Launcher/MODLAUNCHER]: ModLauncher starting: java version 1.8.0_514
     * The Java version is captured in the named group "version".
     * It must be followed by a space or the end of the entry, so versions with removed digits like "21.**.**" are not matched.
     */
    public const string MODLAUNCHER_JAVA_VERSION = 'ModLauncher(?: \S+)? starting: java version (?<version>[0-9._]+)(?=\s|$)';

    /**
     * Matches the start of an entry, the optional bracket without a slash is the thread written by the Modrinth App:
     *   [12:00:00] [main/INFO] [cpw.mods.modlauncher.Launcher/]:
     *   [18:43:19] [main] [cpw.mods.modlauncher.Launcher/INFO]:
     */
    protected static string $pattern = '/^(\[(?:\S+ )?(?:[0-9]{2}:?){3}(?:\.[0-9]+)?\] (?:\[[^\]\/]+\] )?\[[^\]]+\/(\w+)\](?: \[([^\]]+)\])?:).*$/';

    /**
     * @inheritDoc
     */
    public static function getDetectors(): array
    {
        return array_merge(parent::getDetectors(), [
            (new WeightedSinglePatternDetector())->setPattern('/MinecraftForge v[0-9.]+ Initialized/')->setWeight(1)
        ]);
    }

    /**
     * @return AnalyserInterface
     */
    public static function getDefaultAnalyser(): AnalyserInterface
    {
        return new ForgeAnalyser();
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
        return "Forge";
    }
}