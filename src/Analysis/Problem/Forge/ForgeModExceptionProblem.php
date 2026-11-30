<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Forge;

use Aternos\Codex\Minecraft\Analysis\Solution\Mod\ModInstallDifferentVersionSolution;
use Aternos\Codex\Minecraft\Analysis\Solution\Mod\ModRemoveSolution;
use Aternos\Codex\Minecraft\Translator\Translator;

class ForgeModExceptionProblem extends ForgeModProblem
{
    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("mod-exception-problem", ["mod-name" => $this->getModName()]);
    }

    /**
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return [
            '/Caught exception from ([^\(\n]+)/',
            // client-only causes are handled by ForgeClientOnlyModProblem
            '/net\.minecraftforge\.fml\.LoadingFailedException: Loading errors encountered: \[\s+([^\(\n]+) \([^\)]+\) encountered an error during(?![^\n]*\n' . ForgeClientOnlyModProblem::CLIENT_ONLY_CAUSE . ')/'
        ];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        $this->modName = trim($matches[1]);

        $this->addSolution(new ModInstallDifferentVersionSolution($this->getModName()));
        $this->addSolution(new ModRemoveSolution($this->getModName()));
    }
}
