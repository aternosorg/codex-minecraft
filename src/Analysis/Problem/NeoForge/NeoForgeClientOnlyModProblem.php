<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\NeoForge;

use Aternos\Codex\Minecraft\Analysis\Solution\Mod\ModInstallDifferentVersionSolution;
use Aternos\Codex\Minecraft\Analysis\Solution\Mod\ModRemoveSolution;
use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * A mod failed to load on a dedicated server, because it tried to load a client-only class
 * or refused to load, because it is a client-only mod.
 *
 * Only the fatal case is detected (a "Loading errors encountered" block that names the mod).
 * The plain "Attempted to load class ... for invalid dist DEDICATED_SERVER" line is not matched on its own,
 * because it is also logged for skipped client mixins and caught class scans, which are harmless.
 */
class NeoForgeClientOnlyModProblem extends NeoForgeModProblem
{
    /**
     * Matches the cause line NeoForge prints below the failing mod in a "Loading errors encountered" block, e.g.
     * "\t  java.lang.RuntimeException: Attempted to load class net/minecraft/client/gui/screens/Screen for invalid dist DEDICATED_SERVER" or
     * "\t  java.lang.UnsupportedOperationException: Attempting to load a clientside only mod [EMF] on the server, refusing"
     * NeoForge 1.20.4 and older do not indent it and start the line with the formatting code "§7".
     */
    public const string CLIENT_ONLY_CAUSE = '\h*(?:§7)?(?:[\w.$]+: )*(?:Attempted to load class (?<className>\S+) for invalid dist DEDICATED_SERVER|Attempting to load a clientside only mod)';

    protected string $modId;
    protected ?string $className = null;

    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("client-only-mod-problem", ["mod-name" => $this->getModName()]);
    }

    /**
     * Matches the failing mod and the cause line below it:
     * "\t- Controlify (controlify) has failed to load correctly" followed by CLIENT_ONLY_CAUSE
     *
     * NeoForge 1.20.4 and older list the errors without the dash.
     * The crash report repeats the line with a label in front of it, which is not part of the name:
     * "\tFailure message: Controlify (controlify) has failed to load correctly"
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        // the name and id stay on one line, otherwise every "(" makes the pattern scan the rest of the entry
        return ['/^\h*(?:- |Failure message: )?(?<modName>[^\(\n]+) \((?<modId>[^\)\n]+)\) (?:has failed to load correctly|encountered an error during[^\n]*)\n' . static::CLIENT_ONLY_CAUSE . '/m'];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        $this->modName = $matches["modName"];
        $this->modId = $matches["modId"];
        if (!empty($matches["className"])) {
            $this->className = str_replace("/", ".", $matches["className"]);
        }

        $this->addSolution(new ModRemoveSolution($this->getModName()));
        $this->addSolution(new ModInstallDifferentVersionSolution($this->getModName()));
    }

    /**
     * @return string
     */
    public function getModId(): string
    {
        return $this->modId;
    }

    /**
     * @return string|null the client-only class the mod tried to load, e.g. "net.minecraft.client.gui.screens.Screen",
     * or null if the mod refused to load on its own
     */
    public function getClassName(): ?string
    {
        return $this->className;
    }
}
