<?php

namespace App\Services\Provisioning;

use RuntimeException;

class ServerSystemMonitorService
{
    private const COMMAND = '/usr/local/libexec/zeitops/system-monitor';

    public function __construct(private readonly ServerSshService $sshService) {}

    public function snapshot(string $serverId, int $ownerId): array
    {
        $ssh = $this->sshService->connect($serverId, $ownerId);
        $raw = $this->sshService->execute($ssh, self::COMMAND, 20);
        $data = json_decode($raw, true);

        if (!is_array($data) || ($data['schema_version'] ?? null) !== 1) {
            throw new RuntimeException('Unexpected system monitor response.');
        }

        $ranges = [
            'cpu_percent' => [0, 100],
            'memory_total_bytes' => [1, PHP_INT_MAX],
            'memory_used_bytes' => [0, PHP_INT_MAX],
            'disk_total_bytes' => [1, PHP_INT_MAX],
            'disk_used_bytes' => [0, PHP_INT_MAX],
            'uptime_seconds' => [0, PHP_INT_MAX],
            'load_1' => [0, 100000],
            'net_received_bytes' => [0, PHP_INT_MAX],
            'net_sent_bytes' => [0, PHP_INT_MAX],
        ];
        foreach ($ranges as $name => [$min, $max]) {
            if (!isset($data[$name]) || !is_numeric($data[$name]) ||
                !is_finite((float) $data[$name]) ||
                (float) $data[$name] < $min || (float) $data[$name] > $max) {
                throw new RuntimeException('Invalid system monitor metric.');
            }
        }
        if ((float) $data['memory_used_bytes'] > (float) $data['memory_total_bytes'] ||
            (float) $data['disk_used_bytes'] > (float) $data['disk_total_bytes']) {
            throw new RuntimeException('Inconsistent system monitor metrics.');
        }
        if (!is_array($data['services'] ?? null)) {
            throw new RuntimeException('Invalid service metrics.');
        }
        $allowed = ['ssh', 'apache2', 'nginx', 'mysql', 'mariadb', 'php8.3-fpm', 'docker'];
        $services = [];
        foreach ($allowed as $name) {
            $value = $data['services'][$name] ?? 'unknown';
            $services[$name] = in_array($value, ['active', 'inactive', 'failed', 'activating', 'deactivating', 'unknown'], true)
                ? $value : 'unknown';
        }
        return [
            'cpu_percent' => round((float) $data['cpu_percent'], 1),
            'memory_total_bytes' => (int) $data['memory_total_bytes'],
            'memory_used_bytes' => (int) $data['memory_used_bytes'],
            'disk_total_bytes' => (int) $data['disk_total_bytes'],
            'disk_used_bytes' => (int) $data['disk_used_bytes'],
            'uptime_seconds' => (int) $data['uptime_seconds'],
            'load_1' => round((float) $data['load_1'], 2),
            'net_received_bytes' => (int) $data['net_received_bytes'],
            'net_sent_bytes' => (int) $data['net_sent_bytes'],
            'services' => $services,
        ];
    }
}
