<?php

namespace Aternos\Codex\Minecraft\Log\Type;

/**
 * Type of a log, the value is used in the ID of the log, e.g. "fabric/server", and in its translation key, e.g. "type-server"
 */
enum LogType: string
{
    case SERVER = "server";
    case CLIENT = "client";
    case PROXY = "proxy";
    case CRASH_REPORT = "crash-report";
    case NETWORK_PROTOCOL_ERROR_REPORT = "network-protocol-error-report";
    case CONTENT = "content";
}
