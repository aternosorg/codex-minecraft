<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\NeoForge;

use Aternos\Codex\Analysis\InsightInterface;
use Aternos\Codex\Minecraft\Analysis\Solution\File\FileDeleteSolution;
use Aternos\Codex\Minecraft\Analysis\Solution\File\FilePathType;

/**
 * A jar in the mods folder is not a mod for this NeoForge version.
 * NeoForge skips the file and starts without it.
 *
 * NeoForge 1.20.4 skips these files without logging anything.
 */
abstract class NeoForgeSkippedFileProblem extends NeoForgeProblem
{
    protected string $path;

    /**
     * @return string the path of the file as NeoForge logs it, e.g. "mods/fabric-language-kotlin-1.13.2+kotlin.2.1.20.jar"
     */
    public function getPath(): string
    {
        return $this->path;
    }

    /**
     * @return string the name of the file without its folder, e.g. "fabric-language-kotlin-1.13.2+kotlin.2.1.20.jar"
     */
    public function getFileName(): string
    {
        // Windows paths use backslashes, which basename() only splits at on Windows
        return basename(str_replace("\\", "/", $this->path));
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        $this->path = $matches["path"];

        $this->addSolution($this->createFileDeleteSolution());
    }

    /**
     * @return FileDeleteSolution the solution to delete the file, with a relative path below the server root if possible
     */
    protected function createFileDeleteSolution(): FileDeleteSolution
    {
        if (str_starts_with($this->path, "/") || preg_match('/^[a-zA-Z]:[\/\\\\]/', $this->path)) {
            return new FileDeleteSolution($this->path, FilePathType::ABSOLUTE);
        }

        return new FileDeleteSolution("mods/" . $this->getFileName());
    }

    /**
     * The file is logged more than once, e.g. while searching the mods folder and in the crash report.
     *
     * @inheritDoc
     */
    public function isEqual(InsightInterface $insight): bool
    {
        return $insight instanceof static && $this->getFileName() === $insight->getFileName();
    }
}
