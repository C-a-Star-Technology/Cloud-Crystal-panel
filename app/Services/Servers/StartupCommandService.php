<?php

namespace Pterodactyl\Services\Servers;

use Pterodactyl\Models\Server;

class StartupCommandService
{
    private const MAX_PREVIEW_BYTES = 256 * 1024;
    private const OVERSIZED_PREVIEW = '[Startup command is too large to display.]';

    /**
     * Generates a display preview of the server's startup command.
     */
    public function handle(Server $server, bool $hideAllValues = false): string
    {
        $replacements = [
            '{{SERVER_MEMORY}}' => (string) $server->memory,
            '{{SERVER_IP}}' => (string) $server->allocation->ip,
            '{{SERVER_PORT}}' => (string) $server->allocation->port,
        ];

        foreach ($server->variables as $variable) {
            $replacements['{{' . $variable->env_variable . '}}'] ??= ($variable->user_viewable && !$hideAllValues)
                ? (string) ($variable->server_value ?? $variable->default_value)
                : '[hidden]';
        }

        $template = $server->startup;
        $preview = '';
        $offset = 0;

        // Scan only the original template. Check the byte budget before copying each chunk.
        while (preg_match('/\{\{\w++\}\}/', $template, $matches, PREG_OFFSET_CAPTURE, $offset) === 1) {
            [$placeholder, $position] = $matches[0];
            $value = $replacements[$placeholder] ?? $placeholder;
            $literalBytes = $position - $offset;

            if (strlen($preview) + $literalBytes + strlen($value) > self::MAX_PREVIEW_BYTES) {
                return self::OVERSIZED_PREVIEW;
            }

            $preview .= substr($template, $offset, $literalBytes) . $value;
            $offset = $position + strlen($placeholder);
        }

        // Keep the response usable so stored variables can still be edited.
        if (strlen($preview) + strlen($template) - $offset > self::MAX_PREVIEW_BYTES) {
            return self::OVERSIZED_PREVIEW;
        }

        return $preview . substr($template, $offset);
    }
}
