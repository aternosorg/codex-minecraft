<?php

namespace Aternos\Codex\Minecraft\Analyser;

use Aternos\Codex\Minecraft\Analysis\Information\NeoForge\NeoForgeJavaVersionInformation;
use Aternos\Codex\Minecraft\Analysis\Information\NeoForge\NeoForgeVanillaVersionInformation;
use Aternos\Codex\Minecraft\Analysis\Information\NeoForge\NeoForgeVersionInformation;
use Aternos\Codex\Minecraft\Analysis\Information\Vanilla\VanillaVersionInformation;
use Aternos\Codex\Minecraft\Analysis\Problem\NeoForge\NeoForgeBukkitPluginProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\NeoForge\NeoForgeClientOnlyModProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\NeoForge\NeoForgeFabricModProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\NeoForge\NeoForgeForgeModProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\NeoForge\NeoForgeInvalidModFileProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\NeoForge\NeoForgeMixinApplyProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\NeoForge\NeoForgeModDependencyProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\NeoForge\NeoForgeModDependencyVersionProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\NeoForge\NeoForgeModFatalProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\NeoForge\NeoForgeModJavaVersionProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\NeoForge\NeoForgeOptiFineProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\NeoForge\NeoForgeQuiltModProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\VanillaOutOfMemoryErrorProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\VanillaModOutOfMemoryErrorProblem;

class NeoForgeAnalyser extends VanillaAnalyser
{
    public function __construct()
    {
        parent::__construct();
        $this->overridePossibleInsightClass(VanillaOutOfMemoryErrorProblem::class, VanillaModOutOfMemoryErrorProblem::class);
        $this->addPossibleInsightClass(NeoForgeVersionInformation::class);
        $this->overridePossibleInsightClass(VanillaVersionInformation::class, NeoForgeVanillaVersionInformation::class);
        $this->addPossibleInsightClass(NeoForgeJavaVersionInformation::class);
        $this->addPossibleInsightClass(NeoForgeClientOnlyModProblem::class);
        $this->addPossibleInsightClass(NeoForgeMixinApplyProblem::class);
        $this->addPossibleInsightClass(NeoForgeModFatalProblem::class);
        $this->addPossibleInsightClass(NeoForgeModJavaVersionProblem::class);
        $this->addPossibleInsightClass(NeoForgeFabricModProblem::class);
        $this->addPossibleInsightClass(NeoForgeModDependencyProblem::class);
        $this->addPossibleInsightClass(NeoForgeModDependencyVersionProblem::class);
        $this->addPossibleInsightClass(NeoForgeForgeModProblem::class);
        $this->addPossibleInsightClass(NeoForgeQuiltModProblem::class);
        $this->addPossibleInsightClass(NeoForgeBukkitPluginProblem::class);
        $this->addPossibleInsightClass(NeoForgeOptiFineProblem::class);
        $this->addPossibleInsightClass(NeoForgeInvalidModFileProblem::class);
    }
}