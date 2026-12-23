<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Forge;

use Aternos\Codex\Minecraft\Analysis\Solution\General\JavaUpdateSolution;
use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * A mod was compiled for a newer Java version than the server runs on, so a class of the mod cannot be loaded.
 *
 * Forge 1.12 only logs that a class file cannot be read, which is also the message of a corrupt file
 * (and of the agent jars of some hosts), so it is not matched.
 * Forge 1.18 and 1.19 only log that the mod file has no mods, see ForgeModFileMismatchProblem.
 */
class ForgeModJavaVersionProblem extends ForgeModProblem
{
    /**
     * The class file version is 44 higher than the Java version that created it, e.g. 61.0 for Java 17.
     */
    protected const int CLASS_FILE_VERSION_OFFSET = 44;

    protected int $javaVersion;

    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("mod-java-version-problem", [
            "mod-name" => $this->getModName(),
            "java-version" => $this->getJavaVersion()
        ]);
    }

    /**
     * Matches the mod and the class file version that is too new:
     * net.minecraftforge.fml.ModLoadingException: Test TESTA has class loading errors
     * §7java.lang.UnsupportedClassVersionError: testmod/testa/Main has been compiled by a more recent version of the Java Runtime (class file version 69.0), this version of the Java Runtime only recognizes class file versions up to 61.0
     *
     * The mod is named in the exception, in the list of errors and in the crash report ("Failure message: …").
     * Arclight also exists for NeoForge, which adds the mod ID and lists the errors with a dash, both are not part of the name:
     * "\t- Test TESTA (testa) has class loading errors"
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return [
            '/(?:^\h*(?:- )?|ModLoadingException: |Failure message: )(?<mod>[^:\n]+?)(?: \([a-z0-9_]+\))? has class loading errors\n\h*(?:§7)?(?:[\w.$]+\.)?UnsupportedClassVersionError: [^\n]+ \(class file version (?<version>\d+)\.\d+\)/m'
        ];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        $this->modName = $matches["mod"];
        $this->javaVersion = intval($matches["version"]) - static::CLASS_FILE_VERSION_OFFSET;

        $this->addSolution(new JavaUpdateSolution($this->getJavaVersion()));
    }

    /**
     * @return int the lowest Java version that can load the classes of the mod
     */
    public function getJavaVersion(): int
    {
        return $this->javaVersion;
    }
}
