<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Forge;

use Aternos\Codex\Analysis\InsightInterface;
use Aternos\Codex\Minecraft\Analysis\Solution\File\FileDeleteSolution;
use Aternos\Codex\Minecraft\Analysis\Solution\File\FilePathType;
use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * A file in the mods folder is not a Forge mod, because it has neither a mods.toml nor a mod type in its manifest,
 * e.g. a Fabric mod, a NeoForge mod, a Bukkit plugin or a mod for Forge 1.12 and older.
 *
 * Only Forge 1.20.4 stops the server because of such a file, the other versions ignore it.
 */
class ForgeNonForgeModFileProblem extends ForgeProblem
{
    protected string $path;

    /**
     * @return string the absolute path of the file
     */
    public function getPath(): string
    {
        return $this->path;
    }

    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("mod-file-not-forge-problem", ["file-path" => $this->getPath()]);
    }

    /**
     * Matches e.g.:
     * net.minecraftforge.fml.ModLoadingException: Invalid mod file found /server/mods/testfabric.jar
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return ['/Invalid mod file found (?<path>[^\n]+)/'];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        $this->path = $matches["path"];

        $this->addSolution(new FileDeleteSolution($this->getPath(), FilePathType::ABSOLUTE));
    }

    /**
     * The error is logged three times: in the exception, in the crash report and in the list of errors.
     *
     * @inheritDoc
     */
    public function isEqual(InsightInterface $insight): bool
    {
        return $insight instanceof static && $this->getPath() === $insight->getPath();
    }
}
