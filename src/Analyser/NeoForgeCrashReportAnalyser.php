<?php

namespace Aternos\Codex\Minecraft\Analyser;

use Aternos\Codex\Minecraft\Analysis\Information\NeoForge\NeoForgeVersionInformation;
use Aternos\Codex\Minecraft\Analysis\Problem\Forge\ForgeModFatalProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Forge\ForgeModJavaVersionProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\NeoForge\NeoForgeFabricModProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\NeoForge\NeoForgeModDependencyProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\NeoForge\NeoForgeModDependencyVersionProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\VanillaOutOfMemoryErrorProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\VanillaModOutOfMemoryErrorProblem;

class NeoForgeCrashReportAnalyser extends VanillaCrashReportAnalyser
{
    public function __construct()
    {
        parent::__construct();
        $this->overridePossibleInsightClass(VanillaOutOfMemoryErrorProblem::class, VanillaModOutOfMemoryErrorProblem::class);
        $this->addPossibleInsightClass(NeoForgeVersionInformation::class);
        $this->addPossibleInsightClass(ForgeModFatalProblem::class);
        $this->addPossibleInsightClass(ForgeModJavaVersionProblem::class);
        $this->addPossibleInsightClass(NeoForgeFabricModProblem::class);
        $this->addPossibleInsightClass(NeoForgeModDependencyProblem::class);
        $this->addPossibleInsightClass(NeoForgeModDependencyVersionProblem::class);
    }
}