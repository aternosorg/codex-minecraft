<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\NeoForge;

use Aternos\Codex\Minecraft\Analysis\Problem\Forge\ForgeModDependencyProblem;
use Aternos\Codex\Minecraft\Analysis\Solution\Mod\ModInstallSolution;

/**
 * A mod requires another mod that is not installed. NeoForge does not start.
 * A required mod that is installed in another version is reported by NeoForgeModDependencyVersionProblem.
 */
class NeoForgeModDependencyProblem extends ForgeModDependencyProblem
{
    /**
     * Matches a requirement and the line below it, which says that the required mod is not installed.
     *
     * Since Minecraft 1.21, in the log and in the list of loading errors, and in the crash reports of all versions:
     * Mod testa requires testb 1.0 or above
     * Currently, testb is not installed
     *
     * With formatting codes in logs of Minecraft 1.20.4:
     * Mod §etesta§r requires §6testb§r §o1.0 or above§r
     * §7Currently, §6testb§r§7 is §o§nnot installed§r
     *
     * Requirements on Minecraft and NeoForge are skipped, because they are not mods the user could install.
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return [
            'plain' => '/Mod (?<mod>[^\s§]+) requires (?!(?:minecraft|neoforge) )(?<dependency>[^\s§]+) (?<required>[^\n§]+)\n\h*Currently, \S+ is not installed/',
            'formatted' => '/Mod §.(?<mod>[^§\n]+)§. requires §.(?!(?:minecraft|neoforge)§)(?<dependency>[^§\n]+)§. §.(?<required>[^§\n]+)§.\n§7Currently, §.[^§\n]+§.§7 is §.§nnot installed/'
        ];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        $this->modName = $matches["mod"];
        $this->dependencyMods[] = $matches["dependency"];

        $solution = new ModInstallSolution($matches["dependency"]);
        // "1.0 or above" names the lowest version, "below 3.0" does not
        if (preg_match('/^\d\S*/', $matches["required"], $versionMatches)) {
            $solution->setModVersion($versionMatches[0]);
        }
        $this->addSolution($solution);
    }
}
