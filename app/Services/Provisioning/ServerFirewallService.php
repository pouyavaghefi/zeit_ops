<?php

namespace App\Services\Provisioning;

use RuntimeException;

class ServerFirewallService
{
    private const HELPER = '/usr/local/libexec/zeitops/firewall';

    public function __construct(private readonly ServerSshService $sshService) {}

    private function run(string $serverId, int $userId, string $arguments): array
    {
        $ssh = $this->sshService->connect($serverId, $userId);
        $output = $this->sshService->execute(
            $ssh, 'sudo -n ' . self::HELPER . ' ' . $arguments, 35
        );
        $decoded = json_decode($output, true);
        if (!is_array($decoded) || !($decoded['ok'] ?? false)) {
            throw new RuntimeException('Unexpected firewall helper response.');
        }
        return $decoded;
    }

    public function status(string $serverId, int $userId): array
    {
        return $this->run($serverId, $userId, 'status');
    }

    public function add(string $serverId, int $userId, int $ruleId, int $port, string $protocol): void
    {
        $this->validate($ruleId, $port, $protocol);
        $this->run($serverId, $userId, "add {$ruleId} {$port} {$protocol}");
    }

    public function remove(string $serverId, int $userId, int $ruleId, int $port, string $protocol): void
    {
        $this->validate($ruleId, $port, $protocol);
        $this->run($serverId, $userId, "remove {$ruleId} {$port} {$protocol}");
    }

    private function validate(int $id, int $port, string $protocol): void
    {
        if ($id < 1 || $port < 1024 || $port > 65535 || !in_array($protocol, ['tcp', 'udp'], true)) {
            throw new RuntimeException('Invalid managed firewall rule.');
        }
    }
}
