<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Forge;

use Aternos\Codex\Analysis\InsightInterface;
use Aternos\Codex\Minecraft\Analysis\Solution\Mod\ModInstallDifferentVersionSolution;
use Aternos\Codex\Minecraft\Analysis\Solution\Mod\ModRemoveSolution;
use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * A mixin of a mod could not be applied and the game crashed, usually because the mod
 * does not fit the installed Minecraft version or the version of the mod it changes.
 *
 * Only the fatal case is detected, where Mixin throws a MixinApplyError or logs the failure at the fatal level.
 * The "Mixin apply for mod X failed" line is not matched at other levels, because Mixin also logs it as a warning
 * for optional mixins that it skips, and the game keeps running then.
 *
 * Mixin only knows the mod of a mixin config when the loader tells it (Fabric Loader and the Fabric loader of Connector),
 * Forge does not, so the problem names the mixin config then.
 */
class ForgeMixinApplyProblem extends ForgeModProblem
{
    /**
     * Mixin uses this instead of a mod ID when it cannot tell which mod a mixin config belongs to.
     */
    protected const string UNKNOWN_MOD_ID = "(unknown)";

    /**
     * Matches the error Mixin throws when a mixin fails to apply, e.g.
     * "Caused by: org.spongepowered.asm.mixin.throwables.MixinApplyError: Mixin [fabric-resource-loader-v0.mixins.json:ReloadableResourceManagerImplMixin from mod fabric_resource_loader_v0] from phase [DEFAULT] in config [fabric-resource-loader-v0.mixins.json] FAILED during APPLY"
     */
    protected const string MIXIN_APPLY_ERROR = 'MixinApplyError: Mixin \[(?<mixinConfig>[^:\]\n]+):[^ \]\n]+(?: from mod (?<modId>[^\]\n]+))?\] from phase';

    /**
     * Matches the line Mixin logs at the fatal level for a mixin that is required, e.g.
     * "[main/FATAL] [mixin/]: Mixin apply failed testmixin.mixins.json:BrokenMixin -> net.minecraft.server.MinecraftServer: org.spongepowered.asm.mixin.injection.throwables.InvalidInjectionException Critical injection failure: …"
     * or with the mod: "[main/FATAL] [mixin/]: Mixin apply for mod fabric-api failed fabric-resource-loader-v0.mixins.json:ReloadableResourceManagerImplMixin -> net.minecraft.class_3304: …"
     * The same line is a warning for an optional mixin that is skipped, so the level has to be fatal.
     */
    protected const string MIXIN_APPLY_FAILED = '\/FATAL\] \[mixin\/\]: Mixin apply (?:for mod (?<modId>\S+) )?failed (?<mixinConfig>[^:\s]+):\S+ -> ';

    protected string $mixinConfig;

    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        if ($this->isModUnknown()) {
            return Translator::getInstance()->getTranslation("mixin-config-fatal-problem", ["mixin-config" => $this->getMixinConfig()]);
        }
        return Translator::getInstance()->getTranslation("mod-fatal-problem", ["mod-name" => $this->getModName()]);
    }

    /**
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return [
            'apply-error' => '/' . static::MIXIN_APPLY_ERROR . '/',
            'apply-failed' => '/' . static::MIXIN_APPLY_FAILED . '/'
        ];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        $this->mixinConfig = $matches['mixinConfig'];
        $this->modName = ($matches['modId'] ?? '') !== '' ? $matches['modId'] : static::UNKNOWN_MOD_ID;

        if ($this->isModUnknown()) {
            return;
        }

        $this->addSolution(new ModRemoveSolution($this->getModName()));
        $this->addSolution(new ModInstallDifferentVersionSolution($this->getModName()));
    }

    /**
     * @return string the mixin config file of the failed mixin, like "fabric-resource-loader-v0.mixins.json"
     */
    public function getMixinConfig(): string
    {
        return $this->mixinConfig;
    }

    /**
     * @return bool true if Mixin could not tell which mod the failed mixin belongs to
     */
    public function isModUnknown(): bool
    {
        return $this->getModName() === static::UNKNOWN_MOD_ID;
    }

    /**
     * Failed mixins of the same mod are one problem.
     * Without a mod ID, the mixin config is what tells the problems apart.
     *
     * @inheritDoc
     */
    public function isEqual(InsightInterface $insight): bool
    {
        if (!parent::isEqual($insight) || !$insight instanceof static) {
            return false;
        }
        if ($this->isModUnknown()) {
            return $this->getMixinConfig() === $insight->getMixinConfig();
        }
        return true;
    }
}
