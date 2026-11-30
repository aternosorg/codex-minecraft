<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Forge;

use Aternos\Codex\Minecraft\Analysis\Solution\Mod\ModInstallSolution;

class ForgePtrLibDependencyProblem extends ForgeUndefinedModDependencyProblem
{
    /**
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return [
            '/Encountered an unexpected exception\njava\.lang\.NoClassDefFoundError: com\/mia\/craftstudio\/IPackReaderCallback/'
        ];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        $this->modName = "PTRLib";
        $this->addSolution(new ModInstallSolution($this->modName));
    }
}