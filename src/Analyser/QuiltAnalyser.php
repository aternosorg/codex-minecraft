<?php

namespace Aternos\Codex\Minecraft\Analyser;

use Aternos\Codex\Minecraft\Analysis\Information\Quilt\QuiltJavaVersionInformation;
use Aternos\Codex\Minecraft\Analysis\Information\Quilt\QuiltVanillaVersionInformation;
use Aternos\Codex\Minecraft\Analysis\Information\Quilt\QuiltVersionInformation;
use Aternos\Codex\Minecraft\Analysis\Information\Vanilla\VanillaVersionInformation;
use Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\VanillaOutOfMemoryErrorProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\VanillaModOutOfMemoryErrorProblem;

class QuiltAnalyser extends VanillaAnalyser
{
    public function __construct()
    {
        parent::__construct();
        $this->overridePossibleInsightClass(VanillaOutOfMemoryErrorProblem::class, VanillaModOutOfMemoryErrorProblem::class);
        $this->addPossibleInsightClass(QuiltVersionInformation::class);
        $this->overridePossibleInsightClass(VanillaVersionInformation::class, QuiltVanillaVersionInformation::class);
        $this->addPossibleInsightClass(QuiltJavaVersionInformation::class);
    }
}