<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Forge;

use Aternos\Codex\Analysis\InsightInterface;
use Aternos\Codex\Minecraft\Analysis\Solution\File\FileDeleteSolution;
use Aternos\Codex\Minecraft\Analysis\Solution\File\FilePathType;
use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * A mod file has a mods.toml with a mistake that is a mistake of the mod, not of the server:
 * a missing license, an invalid mod ID or a syntax error.
 * The file can be read, so it is not a corrupt file, see ForgeCorruptModFileProblem.
 *
 * Forge 1.16.5 to 1.19.2 do not name the file for a syntax error, so that case is not matched.
 */
class ForgeInvalidModFileProblem extends ForgeProblem
{
    protected string $path;
    protected FilePathType $pathType = FilePathType::ABSOLUTE;

    /**
     * @return string the path of the mod file, relative to the server for a syntax error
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
        return Translator::getInstance()->getTranslation("mod-metadata-invalid-problem", [
            "file-path" => $this->getPath(),
            "metadata-file" => "mods.toml"
        ]);
    }

    /**
     * Matches the mod file that has an invalid mods.toml.
     *
     * A mod without a license, with the path of the file in Forge 1.16.5 to 1.21.1:
     * net.minecraftforge.fml.ModLoadingException: Missing License Information in file Mod File: /server/mods/testa.jar
     * and with a file URL in Forge 1.21.11 and 26.3:
     * net.minecraftforge.fml.ModLoadingException: Missing License Information in file file:///server/mods/testa.jar
     * (Forge 1.21.4 only logs an InvocationTargetException without the message.)
     *
     * A mod with an invalid mod ID, which the mod loader skips on Forge 1.18 to 1.21 and stops on others:
     * [main/ERROR] [ne.mi.fm.lo.mo.ModInfo/FATAL]: Invalid modId found in file /server/mods/testa.jar - Bad-Id does not match the standard: ^[a-z][a-z0-9_]{1,63}$
     *
     * A mods.toml with a syntax error, in Forge 1.20.1 and newer:
     * [main/ERROR] [ne.mi.fm.lo.mo.ModFileParser/]: Mod candidate testa.jar contains a corrupt or misconfigured toml.
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return [
            'license' => '/Missing License Information in file (?:Mod File: |file:\/\/)(?<path>[^\n]+)/',
            'mod-id' => '/Invalid modId found in file (?<path>[^\n]+?) - \S+ does not match the standard/',
            'syntax' => '/Mod candidate (?<file>[^\n]+?) contains a corrupt or misconfigured toml/'
        ];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        if ($patternKey === 'syntax') {
            $this->path = "mods/" . $matches["file"];
            $this->pathType = FilePathType::RELATIVE;
        } else {
            $this->path = $matches["path"];
        }

        $this->addSolution(new FileDeleteSolution($this->getPath(), $this->pathType));
    }

    /**
     * The error is logged more than once, e.g. in the exception, in the crash report and in the list of errors.
     *
     * @inheritDoc
     */
    public function isEqual(InsightInterface $insight): bool
    {
        return $insight instanceof static && $this->getPath() === $insight->getPath();
    }
}
