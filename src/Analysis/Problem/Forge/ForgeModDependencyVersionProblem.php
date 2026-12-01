<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Forge;

use Aternos\Codex\Analysis\InsightInterface;
use Aternos\Codex\Minecraft\Analysis\Solution\Mod\ModInstallDifferentVersionSolution;
use Aternos\Codex\Minecraft\Analysis\Solution\Mod\ModInstallSolution;
use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * A mod requires another mod in a version that is not installed. The required mod is installed, but in another version.
 * A required mod that is not installed at all is reported by ForgeModDependencyProblem.
 */
class ForgeModDependencyVersionProblem extends ForgeModProblem
{
    protected string $dependencyName;
    protected string $requiredVersion;
    protected string $installedVersion;

    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("mod-dependency-version-problem", [
            "mod-name" => $this->getModName(),
            "dependency-mod-name" => $this->getDependencyName(),
            "required-version" => $this->getRequiredVersion(),
            "installed-version" => $this->getInstalledVersion()
        ]);
    }

    /**
     * Matches the requirement and the installed version below it, in the exception and in the list of loading errors:
     * net.minecraftforge.fml.ModLoadingException: Mod §etesta§r requires §6testb§r §o2.0 or above§r
     * §7Currently, §6testb§r§7 is §o1.0.0
     *
     * Requirements on Minecraft and Forge are handled by ForgeModWrongMinecraftVersionProblem and ForgeModWrongForgeVersionProblem.
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return [
            '/Mod §.(?<mod>[^§]+)§. requires §.(?!(?:minecraft|forge)§)(?<dependency>[^§]+)§. §.(?<required>[^§\n]+)§.'
            . ForgeModDependencyProblem::INSTALLED_VERSION_LINE . '(?<installed>[^,§\n]+)/'
        ];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        $this->modName = $matches["mod"];
        $this->dependencyName = $matches["dependency"];
        $this->requiredVersion = $matches["required"];
        $this->installedVersion = $matches["installed"];

        // "2.0 or above" names the lowest version, "below 3.0" does not
        if (preg_match('/^\d\S*/', $this->requiredVersion, $versionMatches)) {
            $this->addSolution(new ModInstallSolution($this->dependencyName, $versionMatches[0]));
        } else {
            $this->addSolution(new ModInstallDifferentVersionSolution($this->dependencyName));
        }
    }

    /**
     * @inheritDoc
     */
    public function isEqual(InsightInterface $insight): bool
    {
        return parent::isEqual($insight)
            && $insight instanceof static
            && $this->getDependencyName() === $insight->getDependencyName();
    }

    /**
     * @return string
     */
    public function getDependencyName(): string
    {
        return $this->dependencyName;
    }

    /**
     * @return string the required versions as Forge writes them, e.g. "2.0 or above"
     */
    public function getRequiredVersion(): string
    {
        return $this->requiredVersion;
    }

    /**
     * @return string
     */
    public function getInstalledVersion(): string
    {
        return $this->installedVersion;
    }
}
