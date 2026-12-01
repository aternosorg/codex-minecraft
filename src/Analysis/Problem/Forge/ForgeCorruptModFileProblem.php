<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Forge;

use Aternos\Codex\Analysis\InsightInterface;
use Aternos\Codex\Minecraft\Analysis\Solution\File\FileDeleteSolution;
use Aternos\Codex\Minecraft\Analysis\Solution\File\FilePathType;
use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * A file in the mods folder is not a valid jar (zip) file, e.g. after an aborted download or upload,
 * or because an HTML page was saved as a jar.
 *
 * Forge 1.12 and 1.16 ignore the file and start the server, Forge 1.18 and newer stop.
 * Only Forge 1.12 to 1.18 write the name of the file, newer versions only write the exception,
 * then the file is unknown and no solution can name it.
 */
class ForgeCorruptModFileProblem extends ForgeProblem
{
    protected ?string $path = null;
    protected FilePathType $pathType = FilePathType::RELATIVE;

    /**
     * @return string|null the path of the corrupt mod file, null if the log does not name it
     */
    public function getPath(): ?string
    {
        return $this->path;
    }

    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        $translator = Translator::getInstance();
        if ($this->getPath() === null) {
            return $translator->getTranslation("mod-file-unknown-corrupt-problem");
        }
        return $translator->getTranslation("mod-file-corrupt-problem", ["file-path" => $this->getPath()]);
    }

    /**
     * Matches a mod file that cannot be read as a zip file.
     *
     * Forge 1.12 writes the name of the file:
     * [main/ERROR] [FML]: Unable to read the jar file testa.jar - ignoring
     *
     * Forge 1.16 and 1.18 write the path of the file:
     * [main/ERROR] [ne.mi.fm.lo.ModDirTransformerDiscoverer/]: Zip Error when loading jar file /server/mods/testa.jar
     *
     * Forge 1.18 to 1.20.1 stop with the exception, without the file:
     * Exception in thread "main" cpw.mods.niofs.union.UnionFileSystem$UncheckedIOException: java.util.zip.ZipException: zip END header not found
     *
     * Newer versions log the discovery of the mods and the exception below it, also without the file:
     * [main/ERROR] [ne.mi.fm.lo.ModDirTransformerDiscoverer/]: Error during early discovery
     * java.util.zip.ZipException: zip END header not found
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return [
            'file-name' => '/Unable to read the jar file (?<file>[^\n]+?) - ignoring/',
            'file-path' => '/Zip Error when loading jar file (?<path>[^\n]+)/',
            'exception-in-main' => '/cpw\.mods\.niofs\.union\.UnionFileSystem\$UncheckedIOException: java\.util\.zip\.ZipException/',
            'early-discovery' => '/ModDirTransformerDiscoverer\/\]: Error during early discovery\njava\.util\.zip\.ZipException/'
        ];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        switch ($patternKey) {
            case 'file-name':
                $this->path = "mods/" . $matches["file"];
                break;
            case 'file-path':
                $this->path = $matches["path"];
                $this->pathType = FilePathType::ABSOLUTE;
                break;
        }

        if ($this->getPath() !== null) {
            $this->addSolution(new FileDeleteSolution($this->getPath(), $this->pathType));
        }
    }

    /**
     * The same file is logged more than once, e.g. by the discovery and by the exception that stops the server.
     * A problem without a file is the exception of a file that is named elsewhere in the log, so it is equal to every file.
     *
     * @inheritDoc
     */
    public function isEqual(InsightInterface $insight): bool
    {
        return $insight instanceof static
            && ($this->getPath() === null || $insight->getPath() === null || $this->getPath() === $insight->getPath());
    }
}
