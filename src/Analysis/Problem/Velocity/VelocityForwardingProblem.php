<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Velocity;

/**
 * A player could not join a backend server, because the player info forwarding
 * between Velocity and that server is not set up the same way on both sides.
 *
 * Velocity logs the kick reason only while 'log-player-connections' is enabled in 'velocity.toml',
 * which is the default.
 */
abstract class VelocityForwardingProblem extends VelocityBackendProblem
{
    /**
     * The start of the line that Velocity logs before the kick reason, with the backend server in the group "server".
     * The player address can also be "<ip address withheld>", so it is matched up to the closing parenthesis:
     * [connected player] Steve (/203.0.113.7:51234): disconnected while connecting to lobby: <kick reason>
     */
    protected const string DISCONNECTED_WHILE_CONNECTING = '\[connected player\] \S+ \([^)]*\): disconnected while connecting to (?<server>\S+): ';
}
