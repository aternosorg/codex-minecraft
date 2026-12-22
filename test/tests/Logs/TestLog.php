<?php

namespace Aternos\Codex\Minecraft\Test\Logs;

use Aternos\Codex\Log\File\PathLogFile;
use Aternos\Codex\Minecraft\Detective\Detective;
use Aternos\Codex\Minecraft\Log\MinecraftLog;
use FilesystemIterator;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

class TestLog
{
    public const string BASE_PATH = __DIR__ . "/../../data/";
    protected string $logPath;

    /**
     * @param string $logPath
     */
    public function __construct(string $logPath)
    {
        $this->setLogPath($logPath);
    }

    /**
     * All logs in test/data, sorted by their path below it
     *
     * @return TestLog[]
     */
    public static function getAll(): array
    {
        $basePath = realpath(static::BASE_PATH);
        $directory = new RecursiveDirectoryIterator($basePath, FilesystemIterator::SKIP_DOTS);
        $allFiles = new RecursiveIteratorIterator($directory);

        $logPaths = [];
        foreach ($allFiles as $file) {
            if ($file->getExtension() !== "log") {
                continue;
            }
            // e.g. "Paper/paper-plugin-disabling.log" or "Paper/Server/1.21.4.log"
            $logPaths[] = substr($file->getPathname(), strlen($basePath) + 1);
        }
        sort($logPaths);

        $testLogs = [];
        foreach ($logPaths as $logPath) {
            $testLogs[] = new TestLog($logPath);
        }
        return $testLogs;
    }

    /**
     * Logs directly in the folder of their software, their output is compared with the JSON file next to them
     *
     * @return TestLog[]
     */
    public static function getAnalysisLogs(): array
    {
        return array_filter(static::getAll(), fn(TestLog $testLog) => !$testLog->isStartLog());
    }

    /**
     * Logs of a normal start, their path says which software, type and version has to be detected
     *
     * @return TestLog[]
     */
    public static function getStartLogs(): array
    {
        return array_filter(static::getAll(), fn(TestLog $testLog) => $testLog->isStartLog());
    }

    /**
     * Start logs are in a folder below the one of their software, e.g. "Fabric/Server/1.21.4.log"
     *
     * @return bool
     */
    public function isStartLog(): bool
    {
        return substr_count($this->logPath, "/") > 1;
    }

    /**
     * Path of the JSON file next to the log with the expected output, which may not exist yet
     *
     * @return string
     */
    public function getExpectedPath(): string
    {
        return dirname($this->getFullLogPath()) . "/" . $this->getName() . ".json";
    }

    /**
     * Detect the type of the log and parse it, without analysing it
     *
     * @return MinecraftLog
     */
    public function getParsedLog(): MinecraftLog
    {
        $logFile = new PathLogFile($this->getFullLogPath());
        $detective = new Detective();
        $detective->setLogFile($logFile);
        $log = $detective->detect();
        $log->parse();
        return $log;
    }

    /**
     * @return string
     */
    public function getOutput(): string
    {
        $log = $this->getParsedLog();
        $log->analyse();
        return json_encode($log, JSON_PRETTY_PRINT);
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return basename($this->getFullLogPath(), ".log");
    }

    /**
     * @return string
     */
    public function getFullLogPath(): string
    {
        return static::BASE_PATH . $this->logPath;
    }

    /**
     * @param string $logPath
     * @return $this
     */
    public function setLogPath(string $logPath): static
    {
        if (str_starts_with($logPath, "/")) {
            $logPath = substr($logPath, strlen(realpath(static::BASE_PATH)) + 1);
        }
        $this->logPath = $logPath;
        return $this;
    }

    /**
     * @return string
     */
    public function getLogPath(): string
    {
        return $this->logPath;
    }
}
