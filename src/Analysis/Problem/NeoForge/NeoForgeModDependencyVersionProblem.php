<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\NeoForge;

use Aternos\Codex\Minecraft\Analysis\Problem\Forge\ForgeModDependencyVersionProblem;

/**
 * A mod requires another mod in a version that is not installed. The required mod is installed, but in another version.
 * A required mod that is not installed at all is reported by NeoForgeModDependencyProblem.
 */
class NeoForgeModDependencyVersionProblem extends ForgeModDependencyVersionProblem
{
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
}
