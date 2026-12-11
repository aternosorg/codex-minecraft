<?php

namespace Aternos\Codex\Minecraft\Analyser;

use Aternos\Codex\Minecraft\Analysis\Information\Velocity\VelocityVersionInformation;
use Aternos\Codex\Minecraft\Analysis\Problem\Vanilla\VanillaOutOfMemoryErrorProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Velocity\VelocityAuthServerProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Velocity\VelocityBackendBungeeCordDisabledProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Velocity\VelocityBackendBungeeForwardingProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Velocity\VelocityBackendForwardingMissingProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Velocity\VelocityBackendOnlineModeProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Velocity\VelocityBackendUnreachableProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Velocity\VelocityForwardingSecretMismatchProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Velocity\VelocityModernForwardingDisabledProblem;
use Aternos\Codex\Minecraft\Analysis\Problem\Velocity\VelocityPortBindProblem;

class VelocityAnalyser extends MinecraftAnalyser
{
    public function __construct()
    {
        $this->addPossibleInsightClass(VanillaOutOfMemoryErrorProblem::class);
        $this->addPossibleInsightClass(VelocityAuthServerProblem::class);
        $this->addPossibleInsightClass(VelocityBackendBungeeCordDisabledProblem::class);
        $this->addPossibleInsightClass(VelocityBackendBungeeForwardingProblem::class);
        $this->addPossibleInsightClass(VelocityBackendForwardingMissingProblem::class);
        $this->addPossibleInsightClass(VelocityBackendOnlineModeProblem::class);
        $this->addPossibleInsightClass(VelocityBackendUnreachableProblem::class);
        $this->addPossibleInsightClass(VelocityForwardingSecretMismatchProblem::class);
        $this->addPossibleInsightClass(VelocityModernForwardingDisabledProblem::class);
        $this->addPossibleInsightClass(VelocityPortBindProblem::class);
        $this->addPossibleInsightClass(VelocityVersionInformation::class);
    }
}
