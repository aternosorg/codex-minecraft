<?php

namespace Aternos\Codex\Minecraft\Test\Detection;

use Aternos\Codex\Minecraft\Test\Logs\TestLog;

/**
 * Log of a normal start in test/start-logs, its path says what has to be detected, see DetectionTest
 */
class StartLog extends TestLog
{
    public const string BASE_PATH = __DIR__ . "/../../start-logs/";
}
