<?php

namespace Aternos\Codex\Minecraft\Analyser;

use Aternos\Codex\Analysis\AnalysisInterface;
use Aternos\Codex\Minecraft\Analysis\Information\Forge\ForgeJavaVersionInformation;
use Aternos\Codex\Minecraft\Analysis\Information\Forge\ForgeVanillaVersionInformation;
use Aternos\Codex\Minecraft\Analysis\Information\Forge\ForgeVersionInformation;
use Aternos\Codex\Minecraft\Analysis\Information\Vanilla\VanillaVersionInformation;
use Aternos\Codex\Minecraft\Analysis\Problem\Forge\ForgeClientOnlyModProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Forge\ForgeCorruptModFileProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Forge\ForgeFmlConfirmProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Forge\ForgeInvalidModFileProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Forge\ForgeJavaVersionTooOldProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Forge\ForgeLanguageProviderMissingProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Forge\ForgeLanguageProviderVersionProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Forge\ForgeMixinApplyProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Forge\ForgeMissingDatapackModProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Forge\ForgeModDependencyCycleProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Forge\ForgeModDependencyProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Forge\ForgeModDependencyVersionProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Forge\ForgeModDuplicateProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Forge\ForgeModExceptionProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Forge\ForgeModFatalProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Forge\ForgeModFileMismatchProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Forge\ForgeModJavaVersionProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Forge\ForgeModWrongForgeVersionProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Forge\ForgeModWrongMinecraftVersionProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Forge\ForgeMultipleModulesExportProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Forge\ForgePtrLibDependencyProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Forge\ForgeWorldMissingModProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Forge\ForgeWorldModVersionProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Forge\ForgeWorldUnidentifiedMappingsProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Forge\ForgeWorldUnknownRegistryTypeProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\VanillaOutOfMemoryErrorProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\VanillaModOutOfMemoryErrorProblem;

class ForgeAnalyser extends VanillaAnalyser
{
    public function __construct()
    {
        parent::__construct();
        $this->overridePossibleInsightClass(VanillaOutOfMemoryErrorProblem::class, VanillaModOutOfMemoryErrorProblem::class);
        $this->addPossibleInsightClass(ForgeVersionInformation::class);
        $this->overridePossibleInsightClass(VanillaVersionInformation::class, ForgeVanillaVersionInformation::class);
        $this->addPossibleInsightClass(ForgeJavaVersionInformation::class);

        $this->addPossibleInsightClass(ForgeFmlConfirmProblem::class);
        $this->addPossibleInsightClass(ForgeJavaVersionTooOldProblem::class);
        $this->addPossibleInsightClass(ForgeWorldMissingModProblem::class);
        $this->addPossibleInsightClass(ForgeWorldModVersionProblem::class);
        $this->addPossibleInsightClass(ForgeWorldUnknownRegistryTypeProblem::class);
        $this->addPossibleInsightClass(ForgeWorldUnidentifiedMappingsProblem::class);
        $this->addPossibleInsightClass(ForgeModDependencyProblem::class);
        $this->addPossibleInsightClass(ForgeModDependencyVersionProblem::class);
        $this->addPossibleInsightClass(ForgeModDependencyCycleProblem::class);
        $this->addPossibleInsightClass(ForgeModDuplicateProblem::class);
        $this->addPossibleInsightClass(ForgeModFatalProblem::class);
        $this->addPossibleInsightClass(ForgeModExceptionProblem::class);
        $this->addPossibleInsightClass(ForgeModWrongMinecraftVersionProblem::class);
        $this->addPossibleInsightClass(ForgeModWrongForgeVersionProblem::class);
        $this->addPossibleInsightClass(ForgePtrLibDependencyProblem::class);
        $this->addPossibleInsightClass(ForgeMultipleModulesExportProblem::class);
        $this->addPossibleInsightClass(ForgeLanguageProviderVersionProblem::class);
        $this->addPossibleInsightClass(ForgeLanguageProviderMissingProblem::class);
        $this->addPossibleInsightClass(ForgeModFileMismatchProblem::class);
        $this->addPossibleInsightClass(ForgeModJavaVersionProblem::class);
        $this->addPossibleInsightClass(ForgeMissingDatapackModProblem::class);
        $this->addPossibleInsightClass(ForgeClientOnlyModProblem::class);
        $this->addPossibleInsightClass(ForgeMixinApplyProblem::class);
        $this->addPossibleInsightClass(ForgeCorruptModFileProblem::class);
        $this->addPossibleInsightClass(ForgeInvalidModFileProblem::class);
    }

    /**
     * Removes the generic fatal error of a mod that is also reported as a client-only mod.
     *
     * Forge 1.18 wraps the client-only cause in an InvocationTargetException, so the list of loading errors
     * only says that the mod "has failed to load correctly", and ForgeModFatalProblem cannot see the cause.
     * The cause is only in the crash report, which ForgeClientOnlyModProblem reads.
     *
     * @inheritDoc
     */
    public function analyse(): AnalysisInterface
    {
        $analysis = parent::analyse();

        $clientOnlyModNames = [];
        foreach ($analysis->getFilteredInsights(ForgeClientOnlyModProblem::class) as $clientOnlyModProblem) {
            $clientOnlyModNames[] = $clientOnlyModProblem->getModName();
        }
        if (count($clientOnlyModNames) === 0) {
            return $analysis;
        }

        $insights = [];
        foreach ($analysis->getInsights() as $insight) {
            $isFatalErrorOfClientOnlyMod = $insight instanceof ForgeModFatalProblem
                && in_array($insight->getModName(), $clientOnlyModNames, true);
            if (!$isFatalErrorOfClientOnlyMod) {
                $insights[] = $insight;
            }
        }
        return $analysis->setInsights($insights);
    }
}
