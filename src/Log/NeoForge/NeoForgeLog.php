<?php

namespace Aternos\Codex\Minecraft\Log\NeoForge;

use Aternos\Codex\Analyser\AnalyserInterface;
use Aternos\Codex\Detective\SinglePatternDetector;
use Aternos\Codex\Minecraft\Analyser\NeoForgeAnalyser;
use Aternos\Codex\Minecraft\Log\Vanilla\VanillaLog;
use Aternos\Codex\Minecraft\Parser\ModLoaderParser;
use Aternos\Codex\Minecraft\Parser\Parser;
use Aternos\Codex\Parser\ParserInterface;
use Aternos\Codex\Parser\PatternParser;

abstract class NeoForgeLog extends VanillaLog
{
    /**
     * Start of an INFO line from the main thread.
     * Usually the level is in the thread bracket, in some logs followed by the logger:
     *   [12:20:31] [main/INFO]:
     *   [21Dec2026 21:58:49.815] [main/INFO] [cpw.mods.modlauncher.Launcher/MODLAUNCHER]:
     * The Modrinth App writes the thread and the logger in separate brackets, with the level after the logger:
     *   [23:20:37] [main] [cpw.mods.modlauncher.Launcher/INFO]:
     */
    protected const string MAIN_INFO_PREFIX = '^\[[^\]]+\] \[main(?:\/INFO\](?: \[[^\]]+\])?|\] \[[^\]]+\/INFO\]): ';

    /**
     * Matches the Java version in the start line of ModLauncher, which NeoForge uses up to Minecraft 1.21.8:
     *   [12:20:31] [main/INFO]: ModLauncher 10.0.9+10.0.9+main.dcd20f30 starting: java version 17.0.10 by Eclipse Adoptium; OS Linux arch amd64 version 5.15.0-88-generic
     *   [21Dec2026 21:58:49.816] [main/INFO] [cpw.mods.modlauncher.Launcher/MODLAUNCHER]: ModLauncher 9.0 starting: java version 21.0.13.1 by Eclipse Adoptium; OS Linux arch amd64 version 6.12.122+deb13-amd64
     * The Java version is captured in the named group "version".
     * It must be followed by a space or the end of the entry, so versions with removed digits like "21.**.**" are not matched.
     */
    public const string MODLAUNCHER_JAVA_VERSION = 'ModLauncher \S+ starting: java version (?<version>[0-9._]+)(?=\s|$)';

    /**
     * Matches the start line of FancyModLoader up to the side, which is CLIENT or DEDICATED_SERVER.
     * It is logged since NeoForge 1.21.9, which no longer uses ModLauncher, and before the mods are loaded:
     *   [23Dez.2026 11:46:59.553] [main/INFO] [net.neoforged.fml.loading.FMLLoader/]: Starting FancyModLoader version 12.0.17 (DEDICATED_SERVER in PROD)
     *   [23:15:17] [main] [net.neoforged.fml.loading.FMLLoader/INFO]: Starting FancyModLoader version 12.0.12 (CLIENT in PROD)
     */
    protected const string FANCY_MOD_LOADER_START = self::MAIN_INFO_PREFIX . 'Starting FancyModLoader version \S+ \(';

    /**
     * Matches the start of an entry, the optional bracket without a slash is the thread written by the Modrinth App:
     *   [12:20:31] [main/INFO]:
     *   [21Dec2026 21:58:49.815] [main/INFO] [cpw.mods.modlauncher.Launcher/MODLAUNCHER]:
     *   [23:20:37] [main] [cpw.mods.modlauncher.Launcher/INFO]:
     */
    protected static string $pattern = '/^(\[(?:\S+ )?(?:[0-9]{2}:?){3}(?:\.[0-9]+)?\] (?:\[[^\]\/]+\] )?\[[^\]]+\/(\w+)\](?: \[([^\]]+)\])?:).*$/';

    /**
     * @inheritDoc
     */
    public static function getDetectors(): array
    {
        return array_merge(parent::getDetectors(), [
            (new SinglePatternDetector())->setPattern('/NeoForge mod loading/'),
            (new SinglePatternDetector())->setPattern('/' . static::MAIN_INFO_PREFIX . 'ModLauncher running: .*--fml\.neoForgeVersion/m')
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