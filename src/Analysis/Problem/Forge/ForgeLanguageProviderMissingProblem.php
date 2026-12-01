<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Forge;

use Aternos\Codex\Minecraft\Analysis\Solution\Mod\ModInstallSolution;
use Aternos\Codex\Minecraft\Analysis\Solution\Mod\ModRemoveSolution;
use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * A mod needs a language provider that is not installed at all, e.g. Kotlin for Forge ("kotlinforforge").
 * A language provider in a version that is too old is reported by ForgeLanguageProviderVersionProblem.
 *
 * The language provider is a mod itself, so the solution is to install the mod with the same ID.
 */
class ForgeLanguageProviderMissingProblem extends ForgeModProblem
{
    protected string $languageProvider = "";

    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("forge-language-provider-missing-problem", [
            "mod-file" => $this->getModName(),
            "language-provider" => $this->getLanguageProvider()
        ]);
    }

    /**
     * Matches the error and the line below it, which says that no version of the language provider was found:
     * Mod File testa.jar needs language provider kotlinforforge:[1,) to load
     * §7We have found none
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return [
            "/Mod File (?<file>[^\/\n]+) needs language provider (?<provider>[\w-]+):.*? to load[\n\s§\da-f]*We have found none/"
        ];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        $this->modName = $matches["file"];
        $this->languageProvider = $matches["provider"];

        $this->addSolution(new ModInstallSolution($this->getLanguageProvider()));
        $this->addSolution(new ModRemoveSolution($this->getModName()));
    }

    /**
     * @return string the ID of the language provider, which is also the ID of the mod that provides it
     */
    public function getLanguageProvider(): string
    {
        return $this->languageProvider;
    }
}
