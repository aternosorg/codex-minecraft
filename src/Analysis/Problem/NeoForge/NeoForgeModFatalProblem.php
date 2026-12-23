<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\NeoForge;

use Aternos\Codex\Minecraft\Analysis\Solution\Mod\ModInstallDifferentVersionSolution;
use Aternos\Codex\Minecraft\Analysis\Solution\Mod\ModRemoveSolution;
use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * A mod threw an error while NeoForge loaded it. NeoForge does not start.
 *
 * Not matched when the mod failed because it is client-only, because NeoForgeClientOnlyModProblem reports that.
 */
class NeoForgeModFatalProblem extends NeoForgeModProblem
{
    protected string $modId;

    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("mod-fatal-problem", ["mod-name" => $this->getModName()]);
    }

    /**
     * Matches the failing mod in the list of loading errors:
     * "\t- Test TESTA (testa) has failed to load correctly"
     *
     * NeoForge 1.20.4 and older list the errors without the dash:
     * "\tTest TESTA (testa) has failed to load correctly"
     *
     * The crash report repeats the line with a label in front of it, which is not part of the name:
     * "\tFailure message: Test TESTA (testa) has failed to load correctly"
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        // the name and id stay on one line, otherwise every "(" makes the pattern scan the rest of the entry
        return ['/^\h*(?:- |Failure message: )?(?<modName>[^\(\n]+) \((?<modId>[^\)\n]+)\) has failed to load correctly(?!\n' . NeoForgeClientOnlyModProblem::CLIENT_ONLY_CAUSE . ')/m'];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        $this->modName = $matches["modName"];
        $this->modId = $matches["modId"];

        $this->addSolution(new ModRemoveSolution($this->getModName()));
        $this->addSolution(new ModInstallDifferentVersionSolution($this->getModName()));
    }

    /**
     * @return string
     */
    public function getModId(): string
    {
        return $this->modId;
    }
}
