<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Velocity;

use Aternos\Codex\Analysis\InsightInterface;

/**
 * A player could not join a backend server, because the player info forwarding
 * between Velocity and that server is not set up the same way on both sides.
 *
 * Velocity logs the kick reason only while 'log-player-connections' is enabled in 'velocity.toml',
 * which is the default.
 */
abstract class VelocityForwardingProblem extends VelocityProblem
{
    /**
     * The start of the line that Velocity logs before the kick reason, with the backend server in the group "server".
     * The player address can also be "<ip address withheld>", so it is matched up to the closing parenthesis:
     * [connected player] Steve (/203.0.113.7:51234): disconnected while connecting to lobby: <kick reason>
     */
    protected const string DISCONNECTED_WHILE_CONNECTING = '\[connected player\] \S+ \([^)]*\): disconnected while connecting to (?<server>\S+): ';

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
     * Adds the solutions for this forwarding problem, after the server name is set.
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
