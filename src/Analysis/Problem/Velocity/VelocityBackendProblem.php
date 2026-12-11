<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Velocity;

use Aternos\Codex\Analysis\InsightInterface;

/**
 * A player could not join a backend server of Velocity.
 * The problem is reported once per backend server, however often players try to join it.
 */
abstract class VelocityBackendProblem extends VelocityProblem
{
    /**
     * The line that Velocity logs before the exception of a failed connection, with the backend server in the group "server".
     * The player address can also be "<ip address withheld>", so it is matched up to the closing parenthesis:
     * [connected player] Steve (/203.0.113.7:51234): unable to connect to server lobby
     */
    protected const string UNABLE_TO_CONNECT = '\[connected player\] \S+ \([^)]*\): unable to connect to server (?<server>\S+)\n';

    protected string $serverName;

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        $this->serverName = $matches["server"];
        $this->addSolutions();
    }

    /**
     * Adds the solutions for this problem, after the server name is set.
     *
     * @return void
     */
    abstract protected function addSolutions(): void;

    /**
     * @return string The name of the backend server in 'velocity.toml'
     */
    public function getServerName(): string
    {
        return $this->serverName;
    }

    /**
     * @param InsightInterface $insight
     * @return bool
     */
    public function isEqual(InsightInterface $insight): bool
    {
        return $insight instanceof static
            && $this->getServerName() === $insight->getServerName();
    }
}
