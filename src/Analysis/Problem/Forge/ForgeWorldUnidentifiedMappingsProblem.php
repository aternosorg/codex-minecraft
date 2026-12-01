<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Forge;

use Aternos\Codex\Analysis\InsightInterface;
use Aternos\Codex\Minecraft\Analysis\Solution\Forge\ForgeInstallDifferentVersionSolution;
use Aternos\Codex\Minecraft\Analysis\Solution\Mod\ModInstallSolution;
use Aternos\Codex\Minecraft\Analysis\Solution\Vanilla\VanillaWorldGenerateSolution;
use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * The world contains registry entries (blocks, items, entities and more) that this server does not know.
 * Forge starts the server anyway and removes these entries from the world.
 *
 * Entries of a mod mean that the mod is missing.
 * Entries of Minecraft mean that the world was saved with a newer version.
 * The problems of all registries with the same causes are equal and are counted as one.
 */
class ForgeWorldUnidentifiedMappingsProblem extends ForgeProblem
{
    protected const string MINECRAFT_NAMESPACE = "minecraft";

    /**
     * @var string[]
     */
    protected array $modNames = [];

    protected bool $minecraftEntries = false;

    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        $translator = Translator::getInstance();
        if (count($this->getModNames()) === 0) {
            return $translator->getTranslation("world-unidentified-mappings-minecraft-problem");
        }

        $modList = "'" . implode("', '", $this->getModNames()) . "'";
        $key = count($this->getModNames()) === 1 ? "world-unidentified-mappings-mod-problem" : "world-unidentified-mappings-mod-problem-plural";
        return $translator->getTranslation($key, ["mod-list" => $modList]);
    }

    /**
     * Matches the registry and the entries below it, one per line with the namespace of the mod in front of the name:
     * [13:53:36] [main/ERROR] [ne.mi.re.GameData/REGISTRIES]: Unidentified mapping from registry minecraft:block
     * 	examplemod:example_block: 1001
     * 	examplemod:example_ore: 1002
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return ['/Unidentified mapping from registry (?<registry>\S+)\n(?<entries>(?:\t[^\n]*+\n?)*+)/'];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        preg_match_all('/^\t(?<namespace>[^:\n]+):/m', $matches["entries"], $entryMatches);
        $namespaces = array_unique($entryMatches["namespace"]);
        sort($namespaces);

        foreach ($namespaces as $namespace) {
            if ($namespace === static::MINECRAFT_NAMESPACE) {
                $this->minecraftEntries = true;
                continue;
            }
            $this->modNames[] = $namespace;
            $this->addSolution(new ModInstallSolution($namespace));
        }

        if ($this->minecraftEntries || count($this->modNames) === 0) {
            $this->addSolution(new ForgeInstallDifferentVersionSolution());
            $this->addSolution(new VanillaWorldGenerateSolution());
        }
    }

    /**
     * @inheritDoc
     */
    public function isEqual(InsightInterface $insight): bool
    {
        return parent::isEqual($insight)
            && $insight instanceof static
            && $this->getModNames() === $insight->getModNames()
            && $this->hasMinecraftEntries() === $insight->hasMinecraftEntries();
    }

    /**
     * Namespaces of the mods whose entries are unknown
     *
     * @return string[]
     */
    public function getModNames(): array
    {
        return $this->modNames;
    }

    /**
     * @return bool
     */
    public function hasMinecraftEntries(): bool
    {
        return $this->minecraftEntries;
    }
}
