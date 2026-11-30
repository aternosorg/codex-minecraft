<?php

namespace Aternos\Codex\Minecraft\Analyser;

use Aternos\Codex\Minecraft\Analysis\Problem\Forge\ForgeHybridOutOfMemoryErrorProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\VanillaModOutOfMemoryErrorProblem;

abstract class ForgeBukkitHybridAnalyser extends ForgeAnalyser
{
    public function __construct()
    {
        parent::__construct();

        foreach (BukkitAnalyser::getInsightClasses() as $insightClass) {
            $this->addPossibleInsightClass($insightClass);
        }
        $this->overridePossibleInsightClass(VanillaModOutOfMemoryErrorProblem::class, ForgeHybridOutOfMemoryErrorProblem::class);
    }
}