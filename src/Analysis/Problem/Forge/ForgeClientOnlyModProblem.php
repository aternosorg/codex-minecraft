<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Forge;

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
 *
 * NeoForge has its own NeoForgeClientOnlyModProblem. Its format is still matched here, because Arclight also exists
 * for NeoForge and is always analysed with the Forge problems.
 */
class ForgeClientOnlyModProblem extends ForgeModProblem
{
    /**
     * Matches the cause line Forge prints below the failing mod in a "Loading errors encountered" block, e.g.
     * "§7java.lang.RuntimeException: Attempted to load class X for invalid dist DEDICATED_SERVER" or
     * "§7java.lang.UnsupportedOperationException: Attempting to load a clientside only mod [EMF] on the server, refusing"
     * Arclight on NeoForge indents it instead: "\t  java.lang.RuntimeException: Attempted to load class X for invalid dist DEDICATED_SERVER"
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
     * Matches the failing mod and the cause line below it, e.g. on Forge
     * "Backpacked (backpacked) has failed to load correctly" followed by CLIENT_ONLY_CAUSE,
     * or on Arclight for NeoForge "\t- Controlify (controlify) has failed to load correctly" followed by CLIENT_ONLY_CAUSE
     *
     * The crash report in the log repeats the line with a label in front of it,
     * which is not part of the name: "\tFailure message: Backpacked (backpacked) has failed to load correctly"
     *
     * Forge 1.18 wraps the cause in an InvocationTargetException, so the line below the mod is
     * "§7java.lang.reflect.InvocationTargetException: null" and the cause is only in the crash report,
     * three lines below the mod:
     * "\tFailure message: Test TESTA (testa) has failed to load correctly"
     * "\t\tjava.lang.reflect.InvocationTargetException: null"
     * "\tMod Version: 1.0.0"
     * "\tMod Issue URL: NOT PROVIDED"
     * "\tException message: java.lang.RuntimeException: Attempted to load class testmod/testa/ClientHelper for invalid dist DEDICATED_SERVER"
     * On Forge 1.18 ForgeModFatalProblem also reports the mod, because the list of loading errors
     * only shows the InvocationTargetException and the client-only cause is too far away to exclude it there.
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return [
            // the name and id stay on one line, otherwise every "(" makes the pattern scan the rest of the entry
            'cause-below-mod' => '/^\h*(?:- |Failure message: )?(?<modName>[^\(\n]+) \((?<modId>[^\)\n]+)\) (?:has failed to load correctly|encountered an error during[^\n]*)\n' . static::CLIENT_ONLY_CAUSE . '/m',
            'crash-report-exception-message' => '/^\h*Failure message: (?<modName>[^\(\n]+) \((?<modId>[^\)\n]+)\) has failed to load correctly\n'
                . '\h+[^\n]*\n\h*Mod Version: [^\n]*\n\h*Mod Issue URL: [^\n]*\n\h*Exception message: ' . static::CLIENT_ONLY_CAUSE . '/m'
        ];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        $this->modName = trim($matches["modName"]);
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
     * @return string|null the client-only class the mod tried to load, e.g. "net.minecraft.client.Minecraft",
     * or null if the mod refused to load on its own
     */
    public function getClassName(): ?string
    {
        return $this->className;
    }
}
