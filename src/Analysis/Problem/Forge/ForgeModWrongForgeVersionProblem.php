<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Forge;

use Aternos\Codex\Minecraft\Analysis\Solution\Forge\ForgeInstallDifferentVersionSolution;
use Aternos\Codex\Minecraft\Analysis\Solution\Mod\ModInstallDifferentVersionSolution;
use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * A mod requires a Forge version that is not installed, e.g. a newer one.
 */
class ForgeModWrongForgeVersionProblem extends ForgeModProblem
{
    protected string $requiredVersion;
    protected string $forgeVersion;

    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("mod-wrong-forge-version-problem", [
            "mod-name" => $this->getModName(),
            "required-version" => $this->getRequiredVersion(),
            "forge-version" => $this->getForgeVersion()
        ]);
    }

    /**
     * Matches the mod, the version it requires and the installed Forge version:
     * net.minecraftforge.fml.ModLoadingException: Mod §etesta§r requires §6forge§r §o999 or above§r
     * §7Currently, §6forge§r§7 is §o47.4.29
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return ['/Mod §.(?<mod>[^§]+)§. requires §.forge§. §.(?<required>[^§\n]*)§.\n§7Currently, §.forge§.§7 is §.(?<version>[^,§\n]+)/'];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        $this->modName = $matches["mod"];
        $this->requiredVersion = $matches["required"];
        $this->forgeVersion = $matches["version"];

        $this->addSolution(new ForgeInstallDifferentVersionSolution());
        $this->addSolution(new ModInstallDifferentVersionSolution($this->getModName()));
    }

    /**
     * @return string
     */
    public function getRequiredVersion(): string
    {
        return $this->requiredVersion;
    }

    /**
     * @return string
     */
    public function getForgeVersion(): string
    {
        return $this->forgeVersion;
    }
}
