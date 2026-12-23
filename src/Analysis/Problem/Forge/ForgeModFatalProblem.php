<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Forge;

use Aternos\Codex\Minecraft\Analysis\Solution\File\FileDeleteSolution;
use Aternos\Codex\Minecraft\Analysis\Solution\Mod\ModInstallDifferentVersionSolution;
use Aternos\Codex\Minecraft\Analysis\Solution\Mod\ModRemoveSolution;
use Aternos\Codex\Minecraft\Translator\Translator;

class ForgeModFatalProblem extends ForgeModProblem
{
    protected string $modId;

    protected ?string $modFileName = null;
    protected ?string $modVersion = null;

    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("mod-fatal-problem", ["mod-name" => $this->getModName()]);
    }

    /**
     * Matches a mod that ended in the errored state in the old Forge mod state table:
     * UCE Techguns{0.1.2_alphatest4.1} [Techguns] (Techguns.beta.1.2_alphatest4.1.jar)
     *
     * or a mod that failed to load on newer Forge versions:
     * Oculus (oculus) has failed to load correctly
     *
     * Arclight also exists for NeoForge, which lists the errors with a dash in front of the name that is not part of it:
     * "\t- Oculus (oculus) has failed to load correctly"
     *
     * The crash report in the log repeats the same line with a label in front of it,
     * which is not part of the name: "\tFailure message: Oculus (oculus) has failed to load correctly"
     *
     * or a mod whose constructor failed on Forge 1.12, which only names the mod ID:
     * net.minecraftforge.fml.common.LoaderException: testa Failed to load new mod instance.
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return [
            'mod-state' => '/U[LCHIJAD]*E\s+(?<modId>\w+)\{(?<modVersion>[^\}]+)\} \[(?<modName>[^\]]+)\] \((?<modFileName>[^\)]+)\)/',
            // client-only causes are handled by ForgeClientOnlyModProblem
            // the name and id stay on one line, otherwise every "(" makes the pattern scan the rest of the entry
            'failed-to-load' => '/^\h*(?:- |Failure message: )?(?<modName>[^\(\n]+) \((?<modId>[^\)\n]+)\) has failed to load correctly(?!\n' . ForgeClientOnlyModProblem::CLIENT_ONLY_CAUSE . ')/m',
            'mod-instance' => '/LoaderException: (?<modId>\S+) Failed to load new mod instance\./'
        ];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        $this->modId = $matches['modId'];
        // Forge 1.12 only names the mod ID when the mod instance cannot be created
        $this->modName = $matches['modName'] ?? $matches['modId'];

        switch ($patternKey) {
            case 'mod-state':
                $this->modVersion = $matches['modVersion'];
                $this->modFileName = $matches['modFileName'];
                $this->addSolution(new FileDeleteSolution("mods/" . $this->getModFileName()));
                break;
            case 'failed-to-load':
            case 'mod-instance':
                $this->addSolution(new ModRemoveSolution($this->getModName()));
                break;
        }

        $this->addSolution(new ModInstallDifferentVersionSolution($this->getModName()));
    }

    /**
     * @return string|null
     */
    public function getModFileName(): ?string
    {
        return $this->modFileName;
    }

    /**
     * @return string|null
     */
    public function getModVersion(): ?string
    {
        return $this->modVersion;
    }

    /**
     * @return string
     */
    public function getModId(): string
    {
        return $this->modId;
    }
}
