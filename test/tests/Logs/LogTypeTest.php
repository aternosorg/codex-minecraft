<?php

namespace Aternos\Codex\Minecraft\Test\Logs;

use Aternos\Codex\Minecraft\Log\Bedrock\BedrockContentLog;
use Aternos\Codex\Minecraft\Log\Fabric\FabricClientLog;
use Aternos\Codex\Minecraft\Log\Fabric\FabricServerLog;
use Aternos\Codex\Minecraft\Log\MinecraftLog;
use Aternos\Codex\Minecraft\Log\Type\LogType;
use Aternos\Codex\Minecraft\Log\Vanilla\VanillaCrashReportLog;
use Aternos\Codex\Minecraft\Log\Vanilla\VanillaNetworkProtocolErrorReportLog;
use Aternos\Codex\Minecraft\Log\Vanilla\VanillaReportLog;
use Aternos\Codex\Minecraft\Log\Velocity\VelocityProxyLog;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class LogTypeTest extends TestCase
{
    /**
     * @return array<string, array{MinecraftLog, LogType, string, string}>
     */
    public static function provideLogsWithType(): array
    {
        return [
            "server" => [new FabricServerLog(), LogType::SERVER, "server", "Server Log"],
            "client" => [new FabricClientLog(), LogType::CLIENT, "client", "Client Log"],
            "proxy" => [new VelocityProxyLog(), LogType::PROXY, "proxy", "Proxy Log"],
            "crash report" => [new VanillaCrashReportLog(), LogType::CRASH_REPORT, "crash-report", "Crash Report"],
            "network protocol error report" => [
                new VanillaNetworkProtocolErrorReportLog(),
                LogType::NETWORK_PROTOCOL_ERROR_REPORT,
                "network-protocol-error-report",
                "Network Protocol Error Report"
            ],
            "content" => [new BedrockContentLog(), LogType::CONTENT, "content", "Content Log"],
        ];
    }

    /**
     * @param MinecraftLog $log
     * @param LogType $type
     * @param string $typeId
     * @param string $typeName
     * @return void
     */
    #[DataProvider('provideLogsWithType')]
    public function test_log_has_type(MinecraftLog $log, LogType $type, string $typeId, string $typeName): void
    {
        $this->assertSame($type, $log->getType());
        $this->assertSame($typeId, $log->getTypeId());
        $this->assertSame($typeName, $log->getTypeName());
    }

    /**
     * @return void
     */
    public function test_log_without_type(): void
    {
        $log = new VanillaReportLog();

        $this->assertNull($log->getType());
        $this->assertNull($log->getTypeId());
        $this->assertSame("Unknown Log", $log->getTypeName());
    }
}
