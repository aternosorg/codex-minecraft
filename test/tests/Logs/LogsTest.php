<?php

namespace Aternos\Codex\Minecraft\Test\Logs;

use Generator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Detects, parses and analyses every log directly in the folder of its software in test/data
 * and compares the result with the JSON file next to it.
 *
 * Every log is its own data set named after its path below test/data,
 * so a new log is tested without generating a test method for it.
 * Logs of a normal start have no JSON file, see DetectionTest.
 */
class LogsTest extends TestCase
{
    /**
     * @return Generator<string, array{string}>
     */
    public static function provideLogPaths(): Generator
    {
        foreach (TestLog::getAnalysisLogs() as $testLog) {
            yield $testLog->getLogPath() => [$testLog->getLogPath()];
        }
    }

    /**
     * @param string $logPath
     * @return void
     */
    #[DataProvider('provideLogPaths')]
    public function test_log_output_matches_expected_json(string $logPath): void
    {
        $log = new TestLog($logPath);
        $this->assertFileExists($log->getExpectedPath(), "Expected output of " . $logPath . " is missing, run 'composer generate-tests'.");
        $this->assertStringEqualsFile($log->getExpectedPath(), $log->getOutput(), $logPath);
    }
}
