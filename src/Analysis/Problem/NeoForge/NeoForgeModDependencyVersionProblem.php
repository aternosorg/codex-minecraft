<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\NeoForge;

use Aternos\Codex\Analysis\InsightInterface;
use Aternos\Codex\Minecraft\Analysis\Solution\Mod\ModInstallDifferentVersionSolution;
use Aternos\Codex\Minecraft\Analysis\Solution\Mod\ModInstallSolution;
use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * A mod requires another mod in a version that is not installed. The required mod is installed, but in another version.
 * A required mod that is not installed at all is reported by NeoForgeModDependencyProblem.
 */
class NeoForgeModDependencyVersionProblem extends NeoForgeModProblem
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
     * Matches a requirement and the line below it, which tells the installed version of the required mod.
     *
     * Since Minecraft 1.21, in the log and in the list of loading errors, and in the crash reports of all versions:
     * Mod testa requires testb 2.0 or above
     * Currently, testb is 1.0.0
     *
     * With formatting codes in logs of Minecraft 1.20.4:
     * Mod §etesta§r requires §6testb§r §o2.0 or above§r
     * §7Currently, §6testb§r§7 is §o1.0.0§r
     *
     * Requirements on Minecraft and NeoForge are skipped, because they are not mods the user could install.
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return [
            'plain' => '/Mod (?<mod>[^\s§]+) requires (?!(?:minecraft|neoforge) )(?<dependency>[^\s§]+) (?<required>[^\n§]+)\n\h*Currently, \S+ is (?!not installed)(?<installed>[^\n§]+)/',
            'formatted' => '/Mod §.(?<mod>[^§\n]+)§. requires §.(?!(?:minecraft|neoforge)§)(?<dependency>[^§\n]+)§. §.(?<required>[^§\n]+)§.\n§7Currently, §.[^§\n]+§.§7 is §.(?!§n)(?<installed>[^§\n]+)/'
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
        if (preg_match('/^\d\S*/', $this->getRequiredVersion(), $versionMatches)) {
            $this->addSolution(new ModInstallSolution($this->getDependencyName(), $versionMatches[0]));
        } else {
            $this->addSolution(new ModInstallDifferentVersionSolution($this->getDependencyName()));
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
     * @return string the ID of the required mod
     */
    public function getDependencyName(): string
    {
        return $this->dependencyName;
    }

    /**
     * @return string the required versions as NeoForge writes them, e.g. "2.0 or above"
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
