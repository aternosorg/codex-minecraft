<?php

namespace Aternos\Codex\Minecraft\Log\NeoForge;

use Aternos\Codex\Detective\SinglePatternDetector;
use Aternos\Codex\Minecraft\Log\Type\ServerLogTypeInterface;

class NeoForgeServerLog extends NeoForgeLog implements ServerLogTypeInterface
{
    /**
     * @inheritDoc
     */
    public static function getDetectors(): array
    {
        return array_merge(parent::getDetectors(), [
            new SinglePatternDetector()->setPattern('/' . static::FANCY_MOD_LOADER_START . 'DEDICATED_SERVER in /m')
        ]);
    }
}
