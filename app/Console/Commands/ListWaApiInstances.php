<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class ListWaApiInstances extends Command
{
    protected $signature = 'whatsapp:instances';

    protected $description = 'List WaAPI instances (use id for WHATSAPP_INSTANCE_ID in .env)';

    public function handle(): int
    {
        $token = config('whatsapp.api_token');
        $baseUrl = rtrim(config('whatsapp.api_base_url', 'https://waapi.app/api/v1'), '/');

        if (empty($token)) {
            $this->error('WHATSAPP_API_TOKEN is not set in .env');
            return self::FAILURE;
        }

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ])->get("{$baseUrl}/instances");

        if (!$response->successful()) {
            $this->error('WaAPI request failed (HTTP ' . $response->status() . ')');
            $this->line($response->body());
            return self::FAILURE;
        }

        $instances = $response->json('instances') ?? $response->json('data.instances') ?? [];

        if (empty($instances)) {
            $this->warn('No instances found. Create one at https://waapi.app/');
            return self::SUCCESS;
        }

        $rows = [];
        foreach ($instances as $instance) {
            $rows[] = [
                $instance['id'] ?? '—',
                $instance['name'] ?? ($instance['instanceName'] ?? '—'),
                $instance['status'] ?? ($instance['instanceStatus'] ?? '—'),
            ];
        }

        $this->table(['ID (WHATSAPP_INSTANCE_ID)', 'Name', 'Status'], $rows);

        if (count($instances) === 1) {
            $id = $instances[0]['id'] ?? null;
            $this->newLine();
            $this->info("Add to .env: WHATSAPP_INSTANCE_ID={$id}");
        } else {
            $this->newLine();
            $this->info('Add the ready instance ID to .env as WHATSAPP_INSTANCE_ID');
        }

        return self::SUCCESS;
    }
}
