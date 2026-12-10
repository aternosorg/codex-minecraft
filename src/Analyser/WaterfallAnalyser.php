<?php

namespace Aternos\Codex\Minecraft\Analyser;

use Aternos\Codex\Minecraft\Analysis\Information\BungeeCord\BungeeCordVersionInformation;
use Aternos\Codex\Minecraft\Analysis\Information\Waterfall\WaterfallVersionInformation;

/**
 * Waterfall is a fork of BungeeCord and logs the same messages,
 * except for the startup line with the version.
 */
class WaterfallAnalyser extends BungeeCordAnalyser
{
    public function __construct()
    {
        parent::__construct();
        $this->overridePossibleInsightClass(BungeeCordVersionInformation::class, WaterfallVersionInformation::class);
    }
}
