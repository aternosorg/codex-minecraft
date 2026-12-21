<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Forge;

use Aternos\Codex\Analysis\InsightInterface;
use Aternos\Codex\Minecraft\Analysis\Solution\File\FileDeleteSolution;
use Aternos\Codex\Minecraft\Analysis\Solution\Mod\ModInstallVersionForDifferentModLoaderSolution;
use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * A jar in the mods folder is only a Fabric mod (it has a fabric.mod.json and no mods.toml).
 * Forge skips the file and starts without it.
 *
 * - Only Forge 1.16 logs this warning.
 * - Forge 1.17 and newer skip Fabric mods without logging anything,
 * - except Forge 1.20.4, which stops the server (see ForgeNonForgeModFileProblem).
 *
 * The line "File ... has been ignored - it is invalid" before it is not matched,
 * because Forge logs it for every jar without a mods.toml, not only for Fabric mods.
 */
class ForgeFabricModProblem extends ForgeProblem
{
    protected string $fileName;

    /**
     * @return string the name of the file in the mods folder, e.g. "fabric-language-kotlin-1.14.4+kotlin.2.5.0.jar"
     */
    public function getFileName(): string
    {
        return $this->fileName;
    }

    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("forge-fabric-mod-problem", ["file-name" => $this->getFileName()]);
    }

    /**
     * Matches the warning after Forge loaded the mods:
     * [main/WARN] [net.minecraftforge.fml.server.ServerModLoader/LOADING]: File fabric-language-kotlin-1.14.4+kotlin.2.5.0.jar is a Fabric mod and cannot be loaded
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return ['/File (?<file>[^\n]+?) is a Fabric mod and cannot be loaded/'];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        $this->fileName = $matches["file"];
        $this->addSolution(new FileDeleteSolution("mods/" . $this->getFileName()));
        $this->addSolution(new ModInstallVersionForDifferentModLoaderSolution($this->getFileName(), "Forge"));
    }

    /**
     * @inheritDoc
     */
    public function isEqual(InsightInterface $insight): bool
    {
        return $insight instanceof static && $this->getFileName() === $insight->getFileName();
    }
}
