<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Velocity;

use Aternos\Codex\Minecraft\Analysis\Solution\General\ConfigSettingSetSolution;
use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * The backend server expects BungeeCord forwarding, but Velocity does not use the forwarding mode 'legacy',
 * so the server does not find the player info in the handshake and stops the connection.
 *
 * The solution changes the proxy instead of the server, because where BungeeCord forwarding is enabled on the server
 * depends on the version ('settings.bungeecord' in 'spigot.yml' or 'proxies.bungee-cord.enabled' in 'config/paper-global.yml'),
 * and 'legacy' works with every server that uses BungeeCord forwarding.
 */
class VelocityBackendBungeeForwardingProblem extends VelocityForwardingProblem
{
    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("velocity-backend-bungee-forwarding-problem", [
            "server-name" => $this->getServerName()
        ]);
    }

    /**
     * Matches the kick reason of Spigot and Paper, for example:
     * [12:00:00] [Netty epoll Worker #3/ERROR] [com.velocitypowered.proxy.connection.client.ConnectedPlayer]: [connected player] Steve (/203.0.113.7:51234): disconnected while connecting to lobby: If you wish to use IP forwarding, please enable it in your BungeeCord config as well!
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return ['/' . static::DISCONNECTED_WHILE_CONNECTING . 'If you wish to use IP forwarding, please enable it in your BungeeCord config as well!/'];
    }

    /**
     * @inheritDoc
     */
    protected function addSolutions(): void
    {
        $this->addSolution(new ConfigSettingSetSolution("velocity.toml", "player-info-forwarding-mode", "legacy"));
    }
}
