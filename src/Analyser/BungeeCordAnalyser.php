<?php

namespace Aternos\Codex\Minecraft\Analyser;

use Aternos\Codex\Minecraft\Analysis\Information\BungeeCord\BungeeCordVersionInformation;

class BungeeCordAnalyser extends MinecraftAnalyser
{
    public function __construct()
    {
        $this->addPossibleInsightClass(BungeeCordVersionInformation::class);
    }
}
