<?php

namespace Aternos\Codex\Minecraft\Log\Forge;

use Aternos\Codex\Detective\SinglePatternDetector;
use Aternos\Codex\Minecraft\Log\Type\ServerLogTypeInterface;

class ForgeServerLog extends ForgeLog implements ServerLogTypeInterface
{
    /**
     * @inheritDoc
     */
    public static function getDetectors(): array
    {
        return array_merge(parent::getDetectors(), [
            // A server that stops before Forge starts, e.g. because of the Java version, only has a stack trace:
            // 	at net.minecraftforge.bootstrap.shim.Main.main(Main.java:32)
            // 	at net.minecraftforge.fml.relauncher.ServerLaunchWrapper.main(ServerLaunchWrapper.java:34)
            (new SinglePatternDetector())->setPattern('/^\tat net\.minecraftforge\.(?:bootstrap\.shim\.Main|fml\.relauncher\.ServerLaunchWrapper)\./m')
        ]);
    }
}
