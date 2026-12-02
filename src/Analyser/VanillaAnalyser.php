<?php

namespace Aternos\Codex\Minecraft\Analyser;

use Aternos\Codex\Minecraft\Analysis\Information\Vanilla\VanillaVersionInformation;
use Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\VanillaAquaticWorldOnOlderVersionProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\VanillaAuthServerProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\VanillaCodeOfConductFolderMissingProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\VanillaDatapackParsingProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\VanillaEulaNotAcceptedProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\VanillaMalformedEncodingProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\VanillaOldPlayerDirectoryProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\VanillaOutOfMemoryErrorProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\VanillaOverworldSettingsMissingProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\VanillaServerIconInvalidProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\VanillaTickingBlockEntityProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\VanillaWorldDataCorruptedProblem;

class VanillaAnalyser extends MinecraftAnalyser
{
    public function __construct()
    {
        $this->addPossibleInsightClass(VanillaAquaticWorldOnOlderVersionProblem::class);
        $this->addPossibleInsightClass(VanillaAuthServerProblem::class);
        $this->addPossibleInsightClass(VanillaCodeOfConductFolderMissingProblem::class);
        $this->addPossibleInsightClass(VanillaDatapackParsingProblem::class);
        $this->addPossibleInsightClass(VanillaEulaNotAcceptedProblem::class);
        $this->addPossibleInsightClass(VanillaMalformedEncodingProblem::class);
        $this->addPossibleInsightClass(VanillaOldPlayerDirectoryProblem::class);
        $this->addPossibleInsightClass(VanillaOutOfMemoryErrorProblem::class);
        $this->addPossibleInsightClass(VanillaOverworldSettingsMissingProblem::class);
        $this->addPossibleInsightClass(VanillaServerIconInvalidProblem::class);
        $this->addPossibleInsightClass(VanillaTickingBlockEntityProblem::class);
        $this->addPossibleInsightClass(VanillaWorldDataCorruptedProblem::class);
        $this->addPossibleInsightClass(VanillaVersionInformation::class);
    }
}
