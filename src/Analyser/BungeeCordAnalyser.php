<?php

namespace Aternos\Codex\Minecraft\Analyser;

use Aternos\Codex\Minecraft\Analysis\Information\BungeeCord\BungeeCordVersionInformation;
use Aternos\Codex\Minecraft\Analysis\Problem\BungeeCord\BungeeCordAuthServerProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\VanillaOutOfMemoryErrorProblem;

class BungeeCordAnalyser extends MinecraftAnalyser
{
    public function __construct()
    {
        $this->addPossibleInsightClass(BungeeCordAuthServerProblem::class);
        $this->addPossibleInsightClass(VanillaOutOfMemoryErrorProblem::class);
        $this->addPossibleInsightClass(BungeeCordVersionInformation::class);
    }
}
