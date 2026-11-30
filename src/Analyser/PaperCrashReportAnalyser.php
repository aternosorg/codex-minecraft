<?php

namespace Aternos\Codex\Minecraft\Analyser;

use Aternos\Codex\Minecraft\Analysis\Problem\Paper\PaperConfigurationParseProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\VanillaOutOfMemoryErrorProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Bukkit\BukkitPluginOutOfMemoryErrorProblem;

class PaperCrashReportAnalyser extends VanillaCrashReportAnalyser
{
    public function __construct()
    {
        parent::__construct();
        $this->overridePossibleInsightClass(VanillaOutOfMemoryErrorProblem::class, BukkitPluginOutOfMemoryErrorProblem::class);
        $this->addPossibleInsightClass(PaperConfigurationParseProblem::class);
    }
}
