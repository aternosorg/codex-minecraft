<?php

namespace Aternos\Codex\Minecraft\Analyser;

use Aternos\Codex\Minecraft\Analysis\Information\Fabric\FabricJavaVersionInformation;
use Aternos\Codex\Minecraft\Analysis\Information\Fabric\FabricVanillaVersionInformation;
use Aternos\Codex\Minecraft\Analysis\Information\Fabric\FabricVersionInformation;
use Aternos\Codex\Minecraft\Analysis\Information\Vanilla\VanillaVersionInformation;
use Aternos\Codex\Minecraft\Analysis\Problem\Fabric\FabricClientOnlyModProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Fabric\FabricCorruptModFileProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Fabric\FabricModDuplicateProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Fabric\FabricEntryStageProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Fabric\FabricIncompatibleModsProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Fabric\FabricInvalidModMetadataProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Fabric\FabricLanguageAdapterProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Fabric\FabricLoaderVersionProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Fabric\FabricMixinApplyProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Fabric\FabricMixinConfigProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Fabric\FabricMixinProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Fabric\FabricModDependencyProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Fabric\FabricModIncompatibleMinecraftVersionProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Fabric\FabricModJavaVersionProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Fabric\FabricModPacketCodecProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Fabric\FabricModSharesBuiltinIdProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Fabric\FabricNonFabricModProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Fabric\FabricServerJarMissingProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\VanillaOutOfMemoryErrorProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\VanillaModOutOfMemoryErrorProblem;

class FabricAnalyser extends VanillaAnalyser
{
    public function __construct()
    {
        parent::__construct();
        $this->overridePossibleInsightClass(VanillaOutOfMemoryErrorProblem::class, VanillaModOutOfMemoryErrorProblem::class);
        $this->addPossibleInsightClass(FabricVersionInformation::class);
        $this->overridePossibleInsightClass(VanillaVersionInformation::class, FabricVanillaVersionInformation::class);
        $this->addPossibleInsightClass(FabricJavaVersionInformation::class);
        $this->addPossibleInsightClass(FabricModDependencyProblem::class);
        $this->addPossibleInsightClass(FabricLanguageAdapterProblem::class);
        $this->addPossibleInsightClass(FabricModIncompatibleMinecraftVersionProblem::class);
        $this->addPossibleInsightClass(FabricModJavaVersionProblem::class);
        $this->addPossibleInsightClass(FabricLoaderVersionProblem::class);
        $this->addPossibleInsightClass(FabricServerJarMissingProblem::class);
        $this->addPossibleInsightClass(FabricMixinProblem::class);
        $this->addPossibleInsightClass(FabricMixinApplyProblem::class);
        $this->addPossibleInsightClass(FabricMixinConfigProblem::class);
        $this->addPossibleInsightClass(FabricIncompatibleModsProblem::class);
        $this->addPossibleInsightClass(FabricModDuplicateProblem::class);
        $this->addPossibleInsightClass(FabricNonFabricModProblem::class);
        $this->addPossibleInsightClass(FabricCorruptModFileProblem::class);
        $this->addPossibleInsightClass(FabricModSharesBuiltinIdProblem::class);
        $this->addPossibleInsightClass(FabricInvalidModMetadataProblem::class);
        $this->addPossibleInsightClass(FabricEntryStageProblem::class);
        $this->addPossibleInsightClass(FabricModPacketCodecProblem::class);
        $this->addPossibleInsightClass(FabricClientOnlyModProblem::class);
    }
}
