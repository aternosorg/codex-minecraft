<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Forge;

use Aternos\Codex\Analysis\InsightInterface;
use Aternos\Codex\Minecraft\Analysis\Solution\Mod\ModInstallDifferentVersionSolution;
use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * The mods that a mod file contains are not the ones that its mods.toml declares.
 * Most of the time the classes of the declared mod are missing or cannot be loaded.
 *
 * Forge stops, because it cannot tell which of the two is right. The mistake is in the mod file.
 */
class ForgeModFileMismatchProblem extends ForgeProblem
{
    protected string $path;

    /**
     * @var string[]
     */
    protected array $declaredMods = [];

    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("mod-file-mismatch-problem", [
            "file-path" => $this->getPath(),
            "metadata-file" => "mods.toml"
        ]);
    }

    /**
     * Matches the file and the mods that were found in it and that its mods.toml declares:
     * [main/FATAL] [ne.mi.fm.ModLoader/LOADING]: File /server/mods/testa.jar constructed 0 mods: [], but had 1 mods specified: [testa]
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return [
            '/File (?<path>[^\n]+?) constructed \d+ mods: \[[^\]\n]*\], but had \d+ mods specified: \[(?<declared>[^\]\n]*)\]/'
        ];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        $this->path = $matches["path"];
        $this->declaredMods = array_values(array_filter(array_map(trim(...), explode(",", $matches["declared"]))));

        foreach ($this->declaredMods as $modId) {
            $this->addSolution(new ModInstallDifferentVersionSolution($modId));
        }
    }

    /**
     * @return string the path of the mod file
     */
    public function getPath(): string
    {
        return $this->path;
    }

    /**
     * @return string[] the IDs of the mods that the mods.toml of the file declares
     */
    public function getDeclaredMods(): array
    {
        return $this->declaredMods;
    }

    /**
     * @inheritDoc
     */
    public function isEqual(InsightInterface $insight): bool
    {
        return $insight instanceof static && $this->getPath() === $insight->getPath();
    }
}
