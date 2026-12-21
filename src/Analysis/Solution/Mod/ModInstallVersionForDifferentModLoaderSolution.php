<?php

namespace Aternos\Codex\Minecraft\Analysis\Solution\Mod;

use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * Install the version of a mod that is made for the installed mod loader, e.g. the Fabric version instead of the Forge version.
 */
class ModInstallVersionForDifferentModLoaderSolution extends ModSolution
{
    protected string $loaderName;

    /**
     * @param string $modName the name of the mod or its file name
     * @param string $loaderName the installed mod loader, e.g. "Fabric"
     */
    public function __construct(string $modName, string $loaderName)
    {
        parent::__construct($modName);
        $this->loaderName = $loaderName;
    }

    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("mod-install-version-for-different-mod-loader-solution", [
            "mod-name" => $this->getModName(),
            "loader-name" => $this->getLoaderName()
        ]);
    }

    /**
     * @return string the installed mod loader, e.g. "Fabric"
     */
    public function getLoaderName(): string
    {
        return $this->loaderName;
    }
}
