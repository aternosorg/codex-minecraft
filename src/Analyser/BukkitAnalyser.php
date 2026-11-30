<?php

namespace Aternos\Codex\Minecraft\Analyser;

use Aternos\Codex\Analysis\PatternInsightInterface;
use Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitAmbiguousPluginNameProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitChunkLoadExceptionProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitHelpYmlInvalidProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitEnumCompatibilityModeProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitDefaultWorldProviderProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitLegacyPluginConversionProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitLegacyPluginProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitMapRendererProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitPermissionsFileProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitPluginAuthMeShutdownProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitPluginMultiverseLoadProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitPluginPermissionsExConfigProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitPluginCommandExceptionProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitPluginDependenciesProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitPluginDependencyProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitPluginDisablingProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitPluginEnablingProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitPluginLoadProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitPluginRuntimeProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitUnsupportedApiVersionProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitUnsupportedClassVersionProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitWatchdogProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitWorldDuplicateProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\VanillaOutOfMemoryErrorProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitPluginOutOfMemoryErrorProblem;

class BukkitAnalyser extends VanillaAnalyser
{
    /**
     * @return class-string<PatternInsightInterface>[]
     */
    public static function getInsightClasses(): array
    {
        return [
            BukkitPluginDependencyProblem::class,
            BukkitAmbiguousPluginNameProblem::class,
            BukkitPluginLoadProblem::class,
            BukkitPluginEnablingProblem::class,
            BukkitPluginRuntimeProblem::class,
            BukkitPluginDisablingProblem::class,
            BukkitPluginCommandExceptionProblem::class,
            BukkitChunkLoadExceptionProblem::class,
            BukkitWorldDuplicateProblem::class,
            BukkitPluginAuthMeShutdownProblem::class,
            BukkitPluginPermissionsExConfigProblem::class,
            BukkitPluginMultiverseLoadProblem::class,
            BukkitPluginDependenciesProblem::class,
            BukkitUnsupportedApiVersionProblem::class,
            BukkitUnsupportedClassVersionProblem::class,
            BukkitLegacyPluginConversionProblem::class,
            BukkitEnumCompatibilityModeProblem::class,
            BukkitDefaultWorldProviderProblem::class,
            BukkitLegacyPluginProblem::class,
            BukkitHelpYmlInvalidProblem::class,
            BukkitMapRendererProblem::class,
            BukkitPermissionsFileProblem::class,
            BukkitWatchdogProblem::class,
        ];
    }

    public function __construct()
    {
        parent::__construct();

        foreach (static::getInsightClasses() as $insightClass) {
            $this->addPossibleInsightClass($insightClass);
        }
        $this->overridePossibleInsightClass(VanillaOutOfMemoryErrorProblem::class, BukkitPluginOutOfMemoryErrorProblem::class);
    }
}
