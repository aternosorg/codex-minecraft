<?php

namespace Aternos\Codex\Minecraft\Analysis\Problem\Velocity;

use Aternos\Codex\Analysis\InsightInterface;
use Aternos\Codex\Minecraft\Analysis\Solution\Proxy\ProxyConfigSettingSetSolution;
use Aternos\Codex\Minecraft\Analysis\Solution\Proxy\ProxyPortChangeSolution;
use Aternos\Codex\Minecraft\Analysis\Solution\Proxy\ProxyPortFreeSolution;
use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * Velocity could not open a port, either for players (setting 'bind') or for the query (setting 'query.port').
 *
 * Either another program already uses the port, or the address in 'bind' does not belong to this machine.
 * Both log the same line, only the exception below it shows the cause.
 * The exception text differs between Netty versions and transports
 * ("bind(..) failed: Address already in use", "bind(..) failed with error(-98): Address already in use",
 * "java.net.BindException: Address already in use"), so only the cause at its end is matched.
 * Other bind errors, like missing permissions for ports below 1024, are not matched.
 */
class VelocityPortBindProblem extends VelocityProblem
{
    protected const string PATTERN_PORT_IN_USE = "port-in-use";
    protected const string PATTERN_ADDRESS_UNAVAILABLE = "address-unavailable";

    protected string $address;
    protected int $port;
    protected string $cause;

    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        if ($this->getCause() === static::PATTERN_ADDRESS_UNAVAILABLE) {
            return Translator::getInstance()->getTranslation("proxy-address-unavailable-problem", [
                "address" => $this->getAddress()
            ]);
        }
        return Translator::getInstance()->getTranslation("proxy-port-in-use-problem", [
            "port" => $this->getPort()
        ]);
    }

    /**
     * Both patterns skip the slash and the optional host name that InetSocketAddress prints before the IP address:
     * [12:00:00] [main/ERROR] [com.velocitypowered.proxy.network.ConnectionManager]: Can't bind to /0.0.0.0:25577
     * io.netty.channel.unix.Errors$NativeIoException: bind(..) failed: Address already in use
     *
     * [12:00:00] [main/ERROR] [com.velocitypowered.proxy.network.ConnectionManager]: Can't bind to /203.0.113.10:25577
     * io.netty.channel.unix.Errors$NativeIoException: bind(..) failed: Cannot assign requested address
     *
     * @inheritDoc
     */
    public static function getPatterns(): array
    {
        return [
            static::PATTERN_PORT_IN_USE => '/Can\'t bind to (?:[^\s\/]*\/)?(?<address>\S+):(?<port>\d+)\n[^\n]*Address already in use/',
            static::PATTERN_ADDRESS_UNAVAILABLE => '/Can\'t bind to (?:[^\s\/]*\/)?(?<address>\S+):(?<port>\d+)\n[^\n]*Cannot assign requested address/'
        ];
    }

    /**
     * @inheritDoc
     */
    public function setMatches(array $matches, mixed $patternKey): void
    {
        $this->address = $matches["address"];
        $this->port = (int)$matches["port"];
        $this->cause = $patternKey;

        if ($patternKey === static::PATTERN_ADDRESS_UNAVAILABLE) {
            $this->addSolution(new ProxyConfigSettingSetSolution("velocity.toml", "bind", "0.0.0.0:" . $this->getPort()));
            return;
        }
        $this->addSolution(new ProxyPortChangeSolution("velocity.toml", $this->getPort()));
        $this->addSolution(new ProxyPortFreeSolution($this->getPort()));
    }

    /**
     * @return string The IP address without the host name, like "0.0.0.0" or "127.0.0.1"
     */
    public function getAddress(): string
    {
        return $this->address;
    }

    /**
     * @return int
     */
    public function getPort(): int
    {
        return $this->port;
    }

    /**
     * @return string "port-in-use" or "address-unavailable"
     */
    public function getCause(): string
    {
        return $this->cause;
    }

    /**
     * @param InsightInterface $insight
     * @return bool
     */
    public function isEqual(InsightInterface $insight): bool
    {
        return $insight instanceof static
            && $this->getPort() === $insight->getPort()
            && $this->getCause() === $insight->getCause();
    }
}
