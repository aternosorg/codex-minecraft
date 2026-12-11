<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Velocity;

use Aternos\Codex\Minecraft\Analysis\Solution\Proxy\ProxyBackendSettingSetSolution;
use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * Velocity uses legacy forwarding, but BungeeCord forwarding is not enabled on the backend server,
 * so the server does not accept the player info in the handshake and stops the connection.
 *
 * Velocity's own hint "does not have BungeeCord IP forwarding correctly enabled" is deliberately not matched:
 * Spigot and Paper always kick with the text below, so Velocity only logs the hint
 * for servers without BungeeCord support like Vanilla, Fabric or Forge, where the setting doesn't exist.
 */
class VelocityBackendBungeeCordDisabledProblem extends VelocityForwardingProblem
{
    protected string $patternKey;

    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("velocity-backend-bungeecord-disabled-problem", [
            "server-name" => $this->getServerName()
        ]);
    }

    /**
     * Matches the kick reason of Spigot and of Paper up to 1.21, for example:
     * [12:00:00] [Netty epoll Worker #3/ERROR] [com.velocitypowered.proxy.connection.client.ConnectedPlayer]: [connected player] Steve (/203.0.113.7:51234): disconnected while connecting to lobby: Unknown data in login hostname, did you forget to enable BungeeCord in spigot.yml?
     *
     * And the kick reason of newer Paper versions, which moved the setting to 'config/paper-global.yml':
     * [12:00:00] [Netty epoll Worker #3/ERROR] [com.velocitypowered.proxy.connection.client.ConnectedPlayer]: [connected player] Steve (/203.0.113.7:51234): disconnected while connecting to lobby: Unknown data in login hostname, did you forget to enable proxies.bungee-cord in paper-global.yml?
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return [
            "spigot" => '/' . static::DISCONNECTED_WHILE_CONNECTING . 'Unknown data in login hostname, did you forget to enable BungeeCord in spigot\.yml\?/',
            "paper-global" => '/' . static::DISCONNECTED_WHILE_CONNECTING . 'Unknown data in login hostname, did you forget to enable proxies\.bungee-cord in paper-global\.yml\?/'
        ];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        $this->patternKey = $patternKey;
        parent::setMatches($matches, $patternKey);
    }

    /**
     * @inheritDoc
     */
    protected function addSolutions(): void
    {
        if ($this->patternKey === "paper-global") {
            $this->addSolution(new ProxyBackendSettingSetSolution($this->getServerName(), "config/paper-global.yml", "proxies.bungee-cord.enabled", "true"));
            return;
        }
        $this->addSolution(new ProxyBackendSettingSetSolution($this->getServerName(), "spigot.yml", "settings.bungeecord", "true"));
    }
}
