<?php

namespace Aternos\Codex\Minecraft\Test\Detection;

use Aternos\Codex\Minecraft\Test\Logs\TestLog;
use Generator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Detects and analyses the logs of normal starts in test/data/<Software>/<Type>/<version>.log.
 *
 * The path of a log says what has to be detected,
 * e.g. "Fabric/Server/1.21.4.log" is a FabricServerLog of version 1.21.4.
 */
class DetectionTest extends TestCase
{
    /**
     * @return Generator<string, array{string}>
     */
    public static function provideStartLogPaths(): Generator
    {
        foreach (TestLog::getStartLogs() as $testLog) {
            yield $testLog->getLogPath() => [$testLog->getLogPath()];
        }
    }

    /**
     * @param string $logPath
     * @return void
     */
    #[DataProvider('provideStartLogPaths')]
    public function test_start_log_is_detected_and_analysed_correctly(string $logPath): void
    {
        // e.g. "Fabric/Server/1.21.4.log"
        [$software, $type, $fileName] = explode("/", $logPath);
        $version = basename($fileName, ".log");

        $log = new TestLog($logPath)->getParsedLog();
        $analysis = $log->analyse();

        // Logs of old versions have their own class, e.g. OldVanillaServerLog
        $this->assertStringEndsWith($software . $type . "Log", $log::class);

        $this->assertSame($software, $log->getName());
        $this->assertSame(strtolower($type), $log->getTypeId());

        // The version is an information of the analysis
        $this->assertSame($version, $log->getVersion());

        // Nothing is wrong in these logs, so the pattern of a problem that is found here is too broad
        $this->assertSame([], array_map(strval(...), $analysis->getProblems()));
    }
}
