<?php

namespace Aternos\Codex\Minecraft\Analyser;

use Aternos\Codex\Minecraft\Analysis\Information\Pocketmine\PocketmineBedrockVersionInformation;
use Aternos\Codex\Minecraft\Analysis\Information\Pocketmine\PocketmineVersionInformation;
use Aternos\Codex\Minecraft\Analysis\Problem\Pocketmine\PocketminePluginDependencyProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Pocketmine\PocketminePluginIncompatibleProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Pocketmine\PocketminePluginRuntimeProblem;

class PocketmineAnalyser extends MinecraftAnalyser
{
    public function __construct()
    {
        $this->addPossibleInsightClass(PocketmineBedrockVersionInformation::class);
        $this->addPossibleInsightClass(PocketmineVersionInformation::class);

        $this->addPossibleInsightClass(PocketminePluginIncompatibleProblem::class);
        $this->addPossibleInsightClass(PocketminePluginDependencyProblem::class);
        $this->addPossibleInsightClass(PocketminePluginRuntimeProblem::class);
    }
}