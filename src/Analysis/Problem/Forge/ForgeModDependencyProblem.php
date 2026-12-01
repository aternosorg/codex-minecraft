<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Forge;

use Aternos\Codex\Analysis\InsightInterface;
use Aternos\Codex\Minecraft\Analysis\Solution\Mod\ModInstallSolution;
use Aternos\Codex\Minecraft\Translator\Translator;

class ForgeModDependencyProblem extends ForgeModProblem
{
    /**
     * The line below a requirement that tells which version of the required mod is installed:
     * §7Currently, §6testb§r§7 is §o1.0.0
     *
     * A mod that is not installed has "§nnot installed" instead of the version.
     * A requirement that has this line is a wrong version, see ForgeModDependencyVersionProblem.
     */
    public const string INSTALLED_VERSION_LINE = '\n§7Currently, §.[^§\n]+§.§7 is §.(?!§n)';

    /**
     * @var string[]
     */
    protected array $dependencyMods = [];

    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        $mods = "'" . implode("', '", $this->getDependencyMods()) . "'";

        if (count($this->getDependencyMods()) === 1) {
            return Translator::getInstance()->getTranslation("mod-dependency-problem", ["mod-name" => $this->getModName(), "dependency-mod-name" => $mods]);
        } else {
            return Translator::getInstance()->getTranslation("mod-dependency-problem-plural", ["mod-name" => $this->getModName(), "dependency-mod-list" => $mods]);
        }
    }

    /**
     * Matches mods that require another mod, e.g. on newer Forge versions:
     * net.minecraftforge.fml.ModLoadingException: Mod §etesta§r requires §6testb§r §o1.0 or above§r
     *
     * Requirements on Minecraft and Forge are skipped, because they are not mods the user could install.
     * They are handled by ForgeModWrongMinecraftVersionProblem and ForgeModWrongForgeVersionProblem.
     * Requirements of a mod that is installed in another version are handled by ForgeModDependencyVersionProblem.
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return [
            'requires-mods' => '/The mod \S+ \(([^\)]+)\) requires mods \[([^\]]+)\] to be available/',
            'missing-mods-exception' => '/net\.minecraftforge\.fml\.common\.MissingModsException: Mod \S+ \((.+)\) requires (.+)/',
            'mod-loading-exception' => '/net\.minecraftforge\.fml\.ModLoadingException: Mod §.([^§]+)§. requires §.(?!(?:minecraft|forge)§)([^§]+)§. §.([^ §]+)[^§]*§.(?!' . static::INSTALLED_VERSION_LINE . ')/',
            // every requirement in the list of loading errors is on its own line, with or without indentation
            // (a pattern that starts at the header of the list has to skip all lines in between and exhausts the JIT stack)
            'loading-failed-exception' => '/^\h*Mod §.([^§]+)§. requires §.(?!(?:minecraft|forge)§)([^§]+)§. §.([^ §]+)[^§]*§.(?!' . static::INSTALLED_VERSION_LINE . ')/m'
        ];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        $this->modName = $matches[1];

        switch ($patternKey) {
            case 'requires-mods':
                $this->dependencyMods[] = $matches[2];
                $this->addSolution(new ModInstallSolution($matches[2]));
                break;
            case 'missing-mods-exception':
                $count = preg_match_all('/(\w+)(?:@\[?([0-9.]+))?[,\]]/', $matches[2], $dependencyMatches);
                if (!$count) {
                    if (preg_match('/\[(\S+)\]/', $matches[2], $dependencyMatches)) {
                        $this->dependencyMods[] = $dependencyMatches[1];
                        $this->addSolution(new ModInstallSolution($dependencyMatches[1]));
                    }
                    return;
                }

                for ($i = 0; $i < $count; $i++) {
                    $name = $dependencyMatches[1][$i];
                    $version = $dependencyMatches[2][$i];
                    $this->dependencyMods[] = $name;

                    $solution = new ModInstallSolution($name);
                    if ($version) {
                        $solution->setModVersion($version);
                    }
                    $this->addSolution($solution);
                }
                break;
            case 'mod-loading-exception':
            case 'loading-failed-exception':
                $this->dependencyMods[] = $matches[2];
                $this->addSolution(new ModInstallSolution($matches[2], $matches[3]));
                break;
        }
    }

    /**
     * @return string[]
     */
    public function getDependencyMods(): array
    {
        return $this->dependencyMods;
    }

    /**
     * @param InsightInterface $insight
     * @return bool
     */
    public function isEqual(InsightInterface $insight): bool
    {
        return parent::isEqual($insight)
            && $insight instanceof static
            && $this->getDependencyMods() == $insight->getDependencyMods();
    }
}