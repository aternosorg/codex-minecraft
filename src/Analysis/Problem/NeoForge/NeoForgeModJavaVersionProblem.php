<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\NeoForge;

use Aternos\Codex\Minecraft\Analysis\Solution\General\JavaUpdateSolution;
use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * A mod was compiled for a newer Java version than the server runs on, so a class of the mod cannot be loaded.
 *
 * NeoForge 1.20.4 to 1.21.x only log that they cannot scan the mod file, which is not matched.
 */
class NeoForgeModJavaVersionProblem extends NeoForgeModProblem
{
    /**
     * The class file version is 44 higher than the Java version that created it, e.g. 71.0 for Java 27.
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
     * Matches the mod in the list of loading errors and the class file version that is too new:
     * "\t- Test TESTA (testa) has class loading errors"
     * "\t  java.lang.UnsupportedClassVersionError: testmod/testa/Main has been compiled by a more recent version of the Java Runtime (class file version 71.0), this version of the Java Runtime only recognizes class file versions up to 69.0"
     *
     * The crash report repeats the line with a label in front of it, which is not part of the name:
     * "\tFailure message: Test TESTA (testa) has class loading errors"
     *
     * The mod ID is optional, because NeoForge 1.20.1 is still based on Forge 1.20.1, which does not write it:
     * "\tFailure message: Test TESTA has class loading errors"
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return ['/^\h*(?:- |Failure message: )?(?<modName>[^:\n]+?)(?: \([a-z0-9_]+\))? has class loading errors\n\h*java\.lang\.UnsupportedClassVersionError: [^\n]+ \(class file version (?<version>\d+)\.\d+\)/m'];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        $this->modName = $matches["modName"];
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
