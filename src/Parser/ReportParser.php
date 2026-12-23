<?php

namespace Aternos\Codex\Minecraft\Parser;

use Aternos\Codex\Log\Line;
use Aternos\Codex\Minecraft\Log\Entry;

class ReportParser extends \Aternos\Codex\Parser\Parser
{

    protected const ReportLevel DEFAULT_LEVEL = ReportLevel::INFO;

    /**
     * @var array<int, array<string>> Regular expression patterns to match log lines to levels
     */
    protected const array PATTERN = [
        ReportLevel::WARNING->value => ["/WARNING: /"],
        ReportLevel::STACKTRACE->value => ["/^\s+at (?:\w+\/+)?\S+\(.+\)$/", "/^(?:Caused by: )?[a-z]+(?:\.[\w$]+)+: /", "/^\\tat [a-z]+\..*$/"],
        ReportLevel::INFO->value => ["/^([^|:]+:) .+$/", "/^(\w+:)$/", "/^(\\t[^:.]+:)$/"],
        ReportLevel::TITLE->value => ["/^-{2,4} .* -{2,4}$/"],
        ReportLevel::COMMENT->value => ["/^\/\/ /"],
    ];

    /**
     * The first line of a failure message in the crash reports of Forge and NeoForge, which can have several lines:
     * 	Failure message: Mod testa requires testb 1.0 or above
     * 		Currently, testb is not installed
     */
    protected const string FAILURE_MESSAGE_PATTERN = '/^\tFailure message: /';

    /**
     * The other lines of a failure message, which are indented further than the first one
     */
    protected const string FAILURE_MESSAGE_CONTINUATION_PATTERN = '/^\t\t/';

    /**
     * Every line becomes its own entry, only the lines of a failure message stay together in one entry
     *
     * @return void
     */
    public function parse(): void
    {
        $entry = null;
        foreach ($this->getLogContentAsArray() as $index => $lineString) {
            $line = new Line($index + 1, $lineString);

            if ($entry !== null && $this->continuesFailureMessage($entry, $line)) {
                $entry->addLine($line);
                continue;
            }

            $entry = $this->createEntry($line);
            $this->log->addEntry($entry);
        }
    }

    /**
     * Check whether the entry is a failure message and the line after it still belongs to it
     *
     * @param Entry $entry
     * @param Line $line
     * @return bool
     */
    protected function continuesFailureMessage(Entry $entry, Line $line): bool
    {
        $firstLine = $entry->getLines()[0];

        return preg_match(static::FAILURE_MESSAGE_PATTERN, $firstLine->getText()) === 1
            && preg_match(static::FAILURE_MESSAGE_CONTINUATION_PATTERN, $line->getText()) === 1;
    }

    /**
     * Create an entry that starts with the line
     *
     * The first matching pattern sets the level and, if it captures one, the prefix.
     * A line that matches no pattern gets the default level.
     *
     * @param Line $line
     * @return Entry
     */
    protected function createEntry(Line $line): Entry
    {
        $entry = new Entry()
            ->addLine($line)
            ->setLevel(static::DEFAULT_LEVEL);

        foreach (static::PATTERN as $level => $patterns) {
            foreach ($patterns as $pattern) {
                if (!preg_match($pattern, $line->getText(), $matches)) {
                    continue;
                }

                $entry->setLevel(ReportLevel::from($level));
                if (isset($matches[1])) {
                    $entry->setPrefix($matches[1]);
                }
                return $entry;
            }
        }

        return $entry;
    }
}
