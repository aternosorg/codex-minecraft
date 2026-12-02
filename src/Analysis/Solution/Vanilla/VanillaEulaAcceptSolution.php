<?php

namespace Aternos\Codex\Minecraft\Analysis\Solution\Vanilla;

use Aternos\Codex\Minecraft\Translator\Translator;

/**
 * Accept the Minecraft EULA in eula.txt.
 *
 * Deliberately not automatable: the owner of the server has to read and agree to the EULA themselves.
 */
class VanillaEulaAcceptSolution extends VanillaSolution
{
    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return Translator::getInstance()->getTranslation("eula-accept-solution");
    }
}
