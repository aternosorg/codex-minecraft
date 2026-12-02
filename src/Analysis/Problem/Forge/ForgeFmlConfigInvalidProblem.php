<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Forge;

use Aternos\Codex\Analysis\InsightInterface;
use Aternos\Codex\Minecraft\Analysis\Solution\File\FileDeleteSolution;
use Aternos\Codex\Minecraft\Analysis\Solution\File\FilePathType;
use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * The FML config file (config/fml.toml) cannot be parsed, e.g. after editing it by hand, and the server stops.
 *
 * Forge creates the file again with default settings when it is missing, so deleting it fixes the start.
 * The parse error is in a "Caused by" further down the stack trace, so it is not part of the message.
 * Forge 1.12 has no fml.toml, so this problem only exists on Forge 1.13 and newer.
 */
class ForgeFmlConfigInvalidProblem extends ForgeProblem
{
    protected string $path;

    /**
     * @return string the absolute path of the FML config file
     */
    public function getPath(): string
    {
        return $this->path;
    }

    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("fml-config-invalid-problem", ["file-path" => $this->getPath()]);
    }

    /**
     * Matches the exception that stops the server, for example:
     * Exception in thread "main" java.lang.RuntimeException: Failed to load FML config from /server/config/fml.toml
     *
     * Forge 1.20.4 and newer wrap it in an InvocationTargetException, then the line starts with "Caused by: ".
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return ['/Failed to load FML config from (?<path>[^\n]+)/'];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        $this->path = $matches["path"];
        $this->addSolution(new FileDeleteSolution($this->getPath(), FilePathType::ABSOLUTE));
    }

    /**
     * @inheritDoc
     */
    public function isEqual(InsightInterface $insight): bool
    {
        return $insight instanceof static && $this->getPath() === $insight->getPath();
    }
}
