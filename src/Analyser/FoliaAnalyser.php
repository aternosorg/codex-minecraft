<?php

namespace Aternos\Codex\Minecraft\Analyser;

use Aternos\Codex\Minecraft\Analysis\Problem\Folia\FoliaPluginRegionalTickingProblem;

class FoliaAnalyser extends PaperAnalyser
{
    public function __construct()
    {
        parent::__construct();
        $this->addPossibleInsightClass(FoliaPluginRegionalTickingProblem::class);
    }
}