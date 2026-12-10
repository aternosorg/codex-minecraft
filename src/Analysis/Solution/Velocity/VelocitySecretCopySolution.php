<?php

namespace Aternos\Codex\Minecraft\Analysis\Solution\Velocity;

use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * Copy the forwarding secret of Velocity to the Paper configuration of a backend server.
 * Deliberately not automatable, because the secret is a file of the proxy and the setting a file of the backend server.
 */
class VelocitySecretCopySolution extends VelocitySolution
{
    protected string $serverName;

    /**
     * @param string $serverName The name of the backend server in 'velocity.toml', like `lobby`
     */
    public function __construct(string $serverName)
    {
        $this->serverName = $serverName;
    }

    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("velocity-secret-copy-solution", [
            "server-name" => $this->getServerName()
        ]);
    }

    /**
     * @return string
     */
    public function getServerName(): string
    {
        return $this->serverName;
    }
}
