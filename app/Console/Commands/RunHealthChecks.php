<?php
// app/Console/Commands/RunHealthChecks.php
namespace App\Console\Commands;

use App\Models\Service;
use App\Models\ServiceEndpoint;
use App\Models\HealthCheck;
use App\Models\Incident;
use App\Notifications\ServiceOutageNotification;
use App\Notifications\ServiceRecoveryNotification;
use Illuminate\Console\Command;
use Illuminate\Http\Client\Pool;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Throwable;

class RunHealthChecks extends Command
{
    protected $signature = 'monitor:run {--max-ms=2000} {--degraded-ms=1200}';
    protected $description = 'Ping all enabled endpoints, record status, and manage incidents.';

    public function handle(): int
    {
        $endpoints = ServiceEndpoint::query()->where('enabled', true)->with('service')->get();
        if ($endpoints->isEmpty()) return self::SUCCESS;

        // Build pooled requests
        $responses = Http::pool(function (Pool $pool) use ($endpoints) {
            return $endpoints->map(function (ServiceEndpoint $ep) use ($pool) {
                $req = Http::withOptions([
                    'http_errors' => false,
                    'timeout'     => max(1, $ep->timeout_ms / 1000),
                    'verify'      => true,
                ])
                    ->withHeaders($ep->headers ?? []);
                $req = $req->retry($ep->retries, 200);
                return $pool->as("ep_{$ep->id}")->send($ep->method, $ep->url);
            })->all();
        });

        $now = now();
        $degradedMs = (int) $this->option('degraded-ms');
        $maxMs      = (int) $this->option('max-ms');

        foreach ($endpoints as $ep) {
            $key = "ep_{$ep->id}";
            $resp = $responses[$key] ?? null;

            $status     = 'down';
            $httpCode   = null;
            $elapsed    = null;
            $error      = null;

            try {
                if ($resp) {
                    $httpCode = $resp->status();
                    $elapsed  = (int) ($resp->transferStats?->getTransferTime() * 1000) ?: null;

                    $okCode   = $httpCode === $ep->expected_status;
                    $okBody   = $ep->expect_body_contains ? str_contains($resp->body(), $ep->expect_body_contains) : true;

                    if ($okCode && $okBody) {
                        if ($elapsed !== null && $elapsed > $maxMs) {
                            $status = 'down'; // timed out beyond SLO despite response
                            $error  = "SLO breach: {$elapsed}ms > {$maxMs}ms";
                        } elseif ($elapsed !== null && $elapsed > $degradedMs) {
                            $status = 'degraded';
                        } else {
                            $status = 'up';
                        }
                    } else {
                        $status = 'down';
                        $error  = !$okCode ? "Unexpected status {$httpCode}" : "Body missing `{$ep->expect_body_contains}`";
                    }
                } else {
                    $status = 'down';
                    $error  = 'No response object';
                }
            } catch (Throwable $e) {
                $status = 'down';
                $error  = $e->getMessage();
            }

            HealthCheck::create([
                'service_endpoint_id' => $ep->id,
                'status'      => $status,
                'response_ms' => $elapsed,
                'http_code'   => $httpCode,
                'error'       => $error,
                'checked_at'  => $now,
            ]);

            $this->updateIncidentState($ep, $status, $error, $elapsed);

            // Update cached summary for the status page
            Cache::put("status:service:{$ep->service_id}", $this->serviceSummary($ep->service_id), now()->addSeconds(50));
        }

        return self::SUCCESS;
    }

    protected function updateIncidentState(ServiceEndpoint $ep, string $status, ?string $error, ?int $elapsed): void
    {
        $service = $ep->service;
        $openIncident = $service->openIncident()->first();

        $allStatuses = $service->endpoints()->with('lastCheck')->get()
            ->map(fn($e) => $e->lastCheck?->status ?? 'down');

        $serviceIsDownOrDegraded = collect($allStatuses)->contains(fn($s) => in_array($s, ['down','degraded'], true));

        if ($serviceIsDownOrDegraded) {
            if (!$openIncident) {
                // Open a new incident and notify once
                $incident = Incident::create([
                    'service_id' => $service->id,
                    'severity'   => collect($allStatuses)->contains('down') ? 'critical' : 'minor',
                    'state'      => 'open',
                    'summary'    => "Service outage detected for {$service->name}",
                    'latest_note'=> $error ?: "Status: {$status}, latency: {$elapsed}ms",
                    'opened_at'  => now(),
                ]);

                $this->notifyOutage($service, $incident);
            } else {
                // Keep updating notes, avoid spamming email
                $openIncident->update([
                    'latest_note' => $error ?: "Status: {$status}, latency: {$elapsed}ms",
                    'state'       => $openIncident->state === 'open' ? 'open' : 'monitoring',
                ]);
            }
        } else if ($openIncident && $openIncident->state !== 'resolved') {
            // Resolve and send recovery notification
            $openIncident->update([
                'state'       => 'resolved',
                'resolved_at' => now(),
                'latest_note' => 'Service has recovered.',
            ]);
            $this->notifyRecovery($service, $openIncident);
        }
    }

    protected function notifyOutage($service, Incident $incident): void
    {
        $emails = config('status.alert_emails', []); // e.g. from .env
        if (empty($emails)) return;

        Notification::route('mail', $emails)
            ->notify(new ServiceOutageNotification($service, $incident));
    }

    protected function notifyRecovery($service, Incident $incident): void
    {
        $emails = config('status.alert_emails', []);
        if (empty($emails)) return;

        Notification::route('mail', $emails)
            ->notify(new ServiceRecoveryNotification($service, $incident));
    }

    public function serviceSummary(int $serviceId): array
    {
        $service = Service::with(['endpoints.lastCheck', 'openIncident'])->find($serviceId);

        $endpoints = $service->endpoints->map(function ($ep) {
            $last = $ep->lastCheck;
            return [
                'endpoint_id' => $ep->id,
                'name'        => $ep->name,
                'url'         => $ep->url,
                'status'      => $last?->status ?? 'unknown',
                'http_code'   => $last?->http_code,
                'response_ms' => $last?->response_ms,
                'checked_at'  => optional($last?->checked_at)?->toIso8601String(),
            ];
        });

        $overall = 'up';
        if ($endpoints->contains(fn($e) => $e['status'] === 'down')) $overall = 'down';
        else if ($endpoints->contains(fn($e) => $e['status'] === 'degraded')) $overall = 'degraded';

        return [
            'service'  => ['id'=>$service->id,'name'=>$service->name,'group'=>$service->group],
            'overall'  => $overall,
            'incident' => $service->openIncident ? [
                'id'        => $service->openIncident->id,
                'state'     => $service->openIncident->state,
                'severity'  => $service->openIncident->severity,
                'summary'   => $service->openIncident->summary,
                'updated_at'=> $service->openIncident->updated_at->toIso8601String(),
            ] : null,
            'endpoints'=> $endpoints->all(),
            'generated_at' => now()->toIso8601String(),
        ];
    }
}

