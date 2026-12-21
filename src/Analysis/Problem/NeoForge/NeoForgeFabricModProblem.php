<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\NeoForge;

use Aternos\Codex\Analysis\InsightInterface;
use Aternos\Codex\Minecraft\Analysis\Solution\File\FileDeleteSolution;
use Aternos\Codex\Minecraft\Analysis\Solution\File\FilePathType;
use Aternos\Codex\Minecraft\Analysis\Solution\Mod\ModInstallVersionForDifferentModLoaderSolution;
use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * A jar in the mods folder is only a Fabric mod (it has a fabric.mod.json and no neoforge.mods.toml).
 * NeoForge skips the file and starts without it.
 */
class NeoForgeFabricModProblem extends NeoForgeProblem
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
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("neoforge-fabric-mod-problem", ["file-name" => $this->getFileName()]);
    }

    /**
     * Matches the warning while NeoForge searches the mods folder:
     * [22:12:05.944] [main/WARN] [loading.moddiscovery.ModDiscoverer/SCAN]: Skipping jar. File mods/fabric-language-kotlin-1.13.2+kotlin.2.1.20.jar is a Fabric mod and cannot be loaded
     *
     * and the same issue in the crash report, if the server crashes for another reason:
     * 	Failure message: File /home/container/mods/paginatedadvancements-2.5.1.jar is a Fabric mod and cannot be loaded
     *
     * The path is relative or absolute, with slashes or backslashes, depending on the system and the NeoForge version.
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return ['/File (?<path>[^\n]+?) is a Fabric mod and cannot be loaded/'];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        $this->path = $matches["path"];
        $this->addSolution($this->createFileDeleteSolution());
        $this->addSolution(new ModInstallVersionForDifferentModLoaderSolution($this->getFileName(), "NeoForge"));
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
     * The file is logged once while searching the mods folder and once more in the crash report.
     *
     * @inheritDoc
     */
    public function isEqual(InsightInterface $insight): bool
    {
        return $insight instanceof static && $this->getFileName() === $insight->getFileName();
    }
}
