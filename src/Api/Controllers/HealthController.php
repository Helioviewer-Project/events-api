<?php

declare(strict_types=1);

namespace Helioviewer\EventsApi\Api\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Helioviewer\EventsApi\Coordinator\CoordinatorInterface;
use Helioviewer\EventsApi\Events\Event;
use Psr\Container\ContainerInterface;

/**
 * GET /health: 200 when every check passes, 500 when any fails. Each check
 * reports ok and its time; failures say only which check failed, never why.
 *
 * @package Helioviewer\EventsApi\Api\Controllers
 * @author  Kasim Necdet Percinel <kasim.n.percinel@nasa.gov>
 */
class HealthController extends Controller
{
    /**
     * Collection runs every few minutes; nothing updated for this long means it stopped
     */
    private const MAX_DATA_AGE_HOURS = 6;

    private CoordinatorInterface $coordinator;
    private ?Event $latest = null;

    public function __construct(ContainerInterface $container)
    {
        parent::__construct($container);
        $this->coordinator = $container->get('coordinator');
    }

    public function check(Request $request, Response $response): Response
    {
        $checks = [
            'database'    => fn() => $this->database(),
            'storage'     => fn() => $this->storage(),
            'cache'       => fn() => $this->redis(),
            'collection'  => fn() => $this->collection(),
            'coordinator' => fn() => $this->coordinatorAnswers(),
        ];

        $results = [];
        foreach ($checks as $name => $check) {
            $results[$name] = $this->run($name, $check);
        }

        $healthy = !in_array(false, array_column($results, 'ok'), true);

        return $this->json($response, [
            'status' => $healthy ? 'ok' : 'fail',
            'time'   => gmdate('Y-m-d H:i:s'),
            'checks' => $results,
        ], $healthy ? 200 : 500)->withHeader('Cache-Control', 'no-store');
    }

    /**
     * @return array{ok: bool, ms: float}
     */
    private function run(string $name, callable $check): array
    {
        $start = microtime(true);
        try {
            $ok = $check();
        } catch (\Throwable $e) {
            $this->logger->error("Health | {$name} | " . $e->getMessage());
            $ok = false;
        }
        return ['ok' => $ok, 'ms' => round((microtime(true) - $start) * 1000, 1)];
    }

    /**
     * The newest event can be read
     */
    private function database(): bool
    {
        $this->latest = $this->eventRepository->getRecent(1)->first();
        return $this->latest !== null;
    }

    /**
     * The newest event's source record is on disk
     */
    private function storage(): bool
    {
        return $this->latest !== null
            && $this->jsonStorage->load("/u/apps/data/sources/{$this->latest->id}.json") !== null;
    }

    /**
     * Redis takes a write and gives it back
     */
    private function redis(): bool
    {
        $value = (string) microtime(true);
        $this->cache->set('health:check', $value, 60);
        return $this->cache->get('health:check') === $value;
    }

    /**
     * Collection is still writing events
     */
    private function collection(): bool
    {
        return $this->latest !== null
            && $this->latest->updated_at->getTimestamp() > time() - self::MAX_DATA_AGE_HOURS * 3600;
    }

    /**
     * The coordinator (primary or fallback) rotates a point
     */
    private function coordinatorAnswers(): bool
    {
        $now = time() - time() % 3600;
        $rotated = $this->coordinator->stonyhurstToHelioprojectiveBatch(
            [['lat' => 0, 'lon' => 0, 'coordinate_time' => $now]],
            $now
        );
        return count($rotated) === 1;
    }
}
