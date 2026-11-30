<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Bukkit;

use Aternos\Codex\Minecraft\Analysis\Solution\General\JavaUpdateSolution;
use Aternos\Codex\Minecraft\Translator\Translator;

class BukkitUnsupportedClassVersionProblem extends BukkitPluginFileProblem
{
    protected ?int $classFileVersion = null;

    /**
     * @return int|null
     */
    public function getJavaVersion(): ?int
    {
        if ($this->classFileVersion === null) {
            return null;
        }

        return $this->classFileVersion - 44;
    }

    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("plugin-java-version-problem", [
            "plugin-name" => $this->getPluginName(),
            "java-version" => $this->getJavaVersion()
        ]);

    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        parent::setMatches($matches, $patternKey);

        if ($matches[3] && is_numeric($matches[3])) {
            $this->classFileVersion = intval($matches[3]);
        }

        $javaVersion = $this->getJavaVersion();
        if ($javaVersion !== null) {
            $this->addSolution(new JavaUpdateSolution($javaVersion));
        }
    }


    /**
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return [
            // < 1.20
            '/Could not load \'plugins[\/\\\\]([^\']+\.jar)\' in (?:folder )?\'([^\']+)\''
            . '\norg\.bukkit\.plugin\.InvalidPluginException: java\.lang\.UnsupportedClassVersionError: .+ \(class file version (\d+)\.\d+\)/',
            // >= 1.20
            '/Could not load plugin \'([^\']+\.jar)\' in folder \'([^\']+)\''
            . '\norg\.bukkit\.plugin\.InvalidPluginException: java\.lang\.UnsupportedClassVersionError: .+ \(class file version (\d+)\.\d+\)/'
        ];
    }
}
