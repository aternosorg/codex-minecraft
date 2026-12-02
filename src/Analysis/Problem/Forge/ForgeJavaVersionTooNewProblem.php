<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Forge;

use Aternos\Codex\Analysis\InsightInterface;
use Aternos\Codex\Minecraft\Analysis\Solution\General\JavaDowngradeSolution;
use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * The server runs on a Java version that is too new for this Forge version, so Forge stops before it starts.
 *
 * Forge 1.16 and older were built for Java 8 and access Java internals that newer Java versions hide.
 * They don't check the Java version, so the error is an exception from the launcher, which doesn't name a Java version.
 */
class ForgeJavaVersionTooNewProblem extends ForgeProblem
{
    /**
     * The Java version that Forge 1.16 and older run on
     */
    protected const string SUPPORTED_JAVA_VERSION = "8";

    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("server-java-version-too-new-problem", [
            "java-version" => static::SUPPORTED_JAVA_VERSION
        ]);
    }

    /**
     * Matches the exception of the launcher of Forge 1.12 and older (LaunchWrapper) on Java 9 and newer:
     * Caused by: java.lang.ClassCastException: class jdk.internal.loader.ClassLoaders$AppClassLoader cannot be cast to class java.net.URLClassLoader (...)
     *
     * or of the launcher of Forge 1.13 to 1.16 (ModLauncher 8) on Java 16 and newer:
     * Exception in thread "main" java.lang.IllegalAccessError: class cpw.mods.modlauncher.SecureJarHandler (in unnamed module @0x28a16582) cannot access class sun.security.util.ManifestEntryVerifier (in module java.base) ...
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return [
            'launch-wrapper' => '/ClassCastException: class jdk\.internal\.loader\.ClassLoaders\$AppClassLoader cannot be cast to class java\.net\.URLClassLoader/',
            'mod-launcher' => '/IllegalAccessError: class cpw\.mods\.modlauncher\.SecureJarHandler [^\n]*cannot access class sun\.security\.util\.ManifestEntryVerifier/'
        ];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        $this->addSolution(new JavaDowngradeSolution(static::SUPPORTED_JAVA_VERSION));
    }

    /**
     * @inheritDoc
     */
    public function isEqual(InsightInterface $insight): bool
    {
        return $insight instanceof static;
    }
}
