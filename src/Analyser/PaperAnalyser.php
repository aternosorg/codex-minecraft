<?php

namespace Aternos\Codex\Minecraft\Analyser;

use Aternos\Codex\Minecraft\Analysis\Problem\Paper\PaperApiVersionLowerThanAllowedProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Paper\PaperServerJarInPluginFolderProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Paper\PaperPluginWithoutDescriptorProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Paper\PaperVersionDowngradeProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Paper\PaperInvalidEventHandlerSignatureProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Paper\PaperUnregisteredClassLoaderProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Paper\PaperPluginUpdateProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Paper\PaperMisconfiguredUpdateDirectoryProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Paper\PaperAmbiguousProvidedNameProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Paper\PaperPluginBootstrapperProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Paper\PaperPluginDataFolderProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Paper\PaperEventListenerMissingClassProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Paper\PaperCircularPluginDependencyProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Paper\PaperRestrictedPluginNameProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Paper\PaperCacheDirInvalidProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Paper\PaperConfigNotWritableProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Paper\PaperNewerConfigVersionProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Paper\PaperVelocitySecretMissingProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Paper\PaperWorldDefaultsMissingProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Paper\PaperConfigurationParseProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Paper\PaperMainThreadCheckProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Paper\PaperInvalidEnumValueProblem;

class PaperAnalyser extends BukkitAnalyser
{
    public function __construct()
    {
        parent::__construct();
        $this->addPossibleInsightClass(PaperVersionDowngradeProblem::class);
        $this->addPossibleInsightClass(PaperApiVersionLowerThanAllowedProblem::class);
        $this->addPossibleInsightClass(PaperServerJarInPluginFolderProblem::class);
        $this->addPossibleInsightClass(PaperUnregisteredClassLoaderProblem::class);
        $this->addPossibleInsightClass(PaperPluginUpdateProblem::class);
        $this->addPossibleInsightClass(PaperMisconfiguredUpdateDirectoryProblem::class);
        $this->addPossibleInsightClass(PaperAmbiguousProvidedNameProblem::class);
        $this->addPossibleInsightClass(PaperPluginBootstrapperProblem::class);
        $this->addPossibleInsightClass(PaperPluginDataFolderProblem::class);
        $this->addPossibleInsightClass(PaperPluginWithoutDescriptorProblem::class);
        $this->addPossibleInsightClass(PaperEventListenerMissingClassProblem::class);
        $this->addPossibleInsightClass(PaperCircularPluginDependencyProblem::class);
        $this->addPossibleInsightClass(PaperRestrictedPluginNameProblem::class);
        $this->addPossibleInsightClass(PaperInvalidEventHandlerSignatureProblem::class);
        $this->addPossibleInsightClass(PaperNewerConfigVersionProblem::class);
        $this->addPossibleInsightClass(PaperConfigNotWritableProblem::class);
        $this->addPossibleInsightClass(PaperWorldDefaultsMissingProblem::class);
        $this->addPossibleInsightClass(PaperVelocitySecretMissingProblem::class);
        $this->addPossibleInsightClass(PaperCacheDirInvalidProblem::class);
        $this->addPossibleInsightClass(PaperConfigurationParseProblem::class);
        $this->addPossibleInsightClass(PaperMainThreadCheckProblem::class);
        $this->addPossibleInsightClass(PaperInvalidEnumValueProblem::class);
    }
}
