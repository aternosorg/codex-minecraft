<?php

namespace Aternos\Codex\Minecraft\Analyser;

use Aternos\Codex\Minecraft\Analysis\Information\Velocity\VelocityVersionInformation;
use Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\VanillaOutOfMemoryErrorProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Velocity\VelocityAuthServerProblem;

class VelocityAnalyser extends MinecraftAnalyser
{
    public function __construct()
    {
        $this->addPossibleInsightClass(VanillaOutOfMemoryErrorProblem::class);
        $this->addPossibleInsightClass(VelocityAuthServerProblem::class);
        $this->addPossibleInsightClass(VelocityVersionInformation::class);
    }
}
