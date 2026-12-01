<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Forge;

use Aternos\Codex\Minecraft\Analysis\Solution\Forge\ForgeInstallDifferentVersionSolution;
use Aternos\Codex\Minecraft\Analysis\Solution\Mod\ModRemoveSolution;
use Aternos\Codex\Minecraft\Translator\Translator;

class ForgeModWrongMinecraftVersionProblem extends ForgeModProblem
{
    protected string $minecraftVersion;

    /**
     * @return string
     */
    public function getMinecraftVersion(): string
    {
        return $this->minecraftVersion;
    }

    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("mod-wrong-minecraft-version-problem", [
            "mod-name" => $this->getModName(),
            "minecraft-version" => $this->getMinecraftVersion()
        ]);
    }

    /**
     * Matches the mod and the installed Minecraft version, in the old format of Forge 1.12:
     * The mod testa does not wish to run in Minecraft version Minecraft 1.12.2. You will have to remove it to play.
     *
     * and in the format of newer Forge versions, where Minecraft is a dependency of the mod:
     * net.minecraftforge.fml.ModLoadingException: Mod §etesta§r requires §6minecraft§r §o1.0 or above, and below 1.1§r
     * §7Currently, §6minecraft§r§7 is §o1.20.1
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return [
            'does-not-wish-to-run' => '/The mod (?<mod>\S+) does not wish to run in Minecraft version Minecraft (?<version>[0-9.]+)\. You will have to remove it to play\./',
            'requires-minecraft' => '/Mod §.(?<mod>[^§]+)§. requires §.minecraft§. §.[^§\n]*§.\n§7Currently, §.minecraft§.§7 is §.(?<version>[^,§\n]+)/'
        ];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        $this->modName = $matches["mod"];
        $this->minecraftVersion = $matches["version"];

        $this->addSolution(new ModRemoveSolution($this->getModName()));
        $this->addSolution(new ForgeInstallDifferentVersionSolution());
    }
}