<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Forge;

use Aternos\Codex\Analysis\InsightInterface;
use Aternos\Codex\Minecraft\Analysis\Solution\File\FileDeleteSolution;
use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * A folder in the mods folder contains the files of an extracted mod jar, so Forge 1.12 and older refuse to start.
 *
 * Forge logs one line per folder below a warning, newer Forge versions ignore folders in the mods folder.
 */
class ForgeExtractedModJarProblem extends ForgeProblem
{
    protected string $folderPath;

    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("extracted-mod-jar-problem", ["folder-path" => $this->getFolderPath()]);
    }

    /**
     * Matches the line Forge logs for every extracted folder in the mods folder, e.g.:
     * [main/FATAL] [FML]: Directory extractedmod contains [MANIFEST.MF]
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return ['/\[FML\]: Directory (?<folder>[^\n]+?) contains \[/'];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        $this->folderPath = "mods/" . $matches["folder"];
        $this->addSolution(new FileDeleteSolution($this->getFolderPath()));
    }

    /**
     * @return string the path of the extracted folder, relative to the server folder, e.g. "mods/extractedmod"
     */
    public function getFolderPath(): string
    {
        return $this->folderPath;
    }

    /**
     * @inheritDoc
     */
    public function isEqual(InsightInterface $insight): bool
    {
        return $insight instanceof static && $this->getFolderPath() === $insight->getFolderPath();
    }
}
