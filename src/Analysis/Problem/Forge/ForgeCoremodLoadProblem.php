<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Forge;

use Aternos\Codex\Minecraft\Analysis\Solution\Mod\ModInstallDifferentVersionSolution;
use Aternos\Codex\Minecraft\Analysis\Solution\Mod\ModRemoveSolution;
use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * Forge 1.12 and older cannot load the class of a coremod that a mod declares in its manifest,
 * e.g. because the mod is broken or made for another Minecraft version.
 *
 * The server still starts, but without the coremod, so the mod usually doesn't work.
 * The name of the coremod is the name it declares or the simple name of its class, not necessarily the name of the mod.
 */
class ForgeCoremodLoadProblem extends ForgeModProblem
{
    protected string $className;

    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("coremod-load-problem", [
            "mod-name" => $this->getModName(),
            "class-name" => $this->getClassName()
        ]);
    }

    /**
     * Matches e.g.:
     * [main/ERROR] [FML]: Coremod NoSuchPlugin: Unable to class load the plugin testmod.NoSuchPlugin
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return ['/\[FML\]: Coremod (?<coremod>[^\n]+?): Unable to class load the plugin (?<class>\S+)/'];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        $this->modName = $matches["coremod"];
        $this->className = $matches["class"];

        $this->addSolution(new ModInstallDifferentVersionSolution($this->getModName()));
        $this->addSolution(new ModRemoveSolution($this->getModName()));
    }

    /**
     * @return string the class of the coremod that could not be loaded, e.g. "testmod.NoSuchPlugin"
     */
    public function getClassName(): string
    {
        return $this->className;
    }
}
