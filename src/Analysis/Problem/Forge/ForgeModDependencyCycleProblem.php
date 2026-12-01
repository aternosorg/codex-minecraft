<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Forge;

use Aternos\Codex\Analysis\InsightInterface;
use Aternos\Codex\Minecraft\Analysis\Solution\Mod\ModRemoveSolution;
use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * Mods require each other to load after one another, e.g. A after B and B after A, so Forge cannot sort them.
 *
 * The log names the mods of the cycle in Forge 1.12 and from Forge 1.21.4 on.
 * Forge 1.16.5 to 1.21.1 only log the objects of the mod files, then no mod is named and no solution is added.
 */
class ForgeModDependencyCycleProblem extends ForgeProblem
{
    /**
     * @var string[]
     */
    protected array $modNames = [];

    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("mod-dependency-cycle-problem");
    }

    /**
     * Matches the sorting error of the mod loader.
     *
     * Forge 1.12 names the mods in the node list of the cycle:
     * [Server thread/FATAL] [FML]: Likely cycle is in : [Dummy Container (AfterAll) @368741658, FMLMod:testa{1.0.0}, FMLMod:testb{1.0.0}]
     *
     * Forge 1.16.5 to 1.21.1 do not name the mods:
     * [main/ERROR] [ne.mi.fm.lo.ModSorter/LOADING]: Mod Sorting failed.
     * Detected Cycles: [[net.minecraftforge.fml.loading.moddiscovery.ModFileInfo@535b8c24, net.minecraftforge.fml.loading.moddiscovery.ModFileInfo@676f0a60]]
     *
     * Forge 1.21.4 and newer name the mods below the error:
     * [main/ERROR] [ne.mi.fm.lo.ModSorter/LOADING]: Mod Sorting failed - Detected Cycles:
     * 	Cycle:
     * 		Mod: testa AFTER testb
     * 		Mod: testb AFTER testa
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return [
            'node-list' => '/Likely cycle is in : \[(?<nodes>[^\n]+)\]/',
            'detected-cycles' => '/Mod Sorting failed\.\nDetected Cycles: \[/',
            'cycle-block' => '/Mod Sorting failed - Detected Cycles:\h*(?<cycles>(?:\n\t[^\n]*+)*+)/'
        ];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        if ($patternKey === 'node-list') {
            preg_match_all('/FMLMod:(?<mod>[^{,\]]+)/', $matches["nodes"], $modMatches);
            $this->modNames = $modMatches["mod"];
        } elseif ($patternKey === 'cycle-block') {
            preg_match_all('/^\t+Mod: (?<mod>\S+) (?:AFTER|BEFORE) /m', $matches["cycles"], $modMatches);
            $this->modNames = $modMatches["mod"];
        }

        $this->modNames = array_values(array_unique($this->modNames));
        sort($this->modNames);
        foreach ($this->modNames as $modName) {
            $this->addSolution(new ModRemoveSolution($modName));
        }
    }

    /**
     * @return string[] the mods of the cycle, empty if the log does not name them
     */
    public function getModNames(): array
    {
        return $this->modNames;
    }

    /**
     * The same cycle can be logged more than once.
     *
     * @inheritDoc
     */
    public function isEqual(InsightInterface $insight): bool
    {
        return $insight instanceof static && $this->getModNames() === $insight->getModNames();
    }
}
