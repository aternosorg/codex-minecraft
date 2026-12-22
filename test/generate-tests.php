<?php

use Aternos\Codex\Minecraft\Test\Logs\TestLog;

date_default_timezone_set('UTC');
require_once __DIR__ . '/../vendor/autoload.php';

// Writes the expected output of every log directly in the folder of its software in test/data
// to the JSON file next to it, LogsTest compares the output with these files.
// Logs of a normal start have no JSON file, DetectionTest takes the expectation from their path.
foreach (TestLog::getAnalysisLogs() as $testLog) {
    $expectedPath = $testLog->getExpectedPath();
    $output = $testLog->getOutput();

    if (file_exists($expectedPath) && file_get_contents($expectedPath) === $output) {
        continue;
    }
    file_put_contents($expectedPath, $output);
    echo "Updated '" . $testLog->getLogPath() . "'" . PHP_EOL;
}
