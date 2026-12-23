<?php

namespace Helioviewer\EventsApi\Api\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class RegionController extends Controller
{
    /**
     * Seconds both region responses stay cached (in Redis and for clients)
     */
    private const CACHE_TTL = 600;

    /**
     * Get all regions with event counts
     */
    public function getAll(Request $request, Response $response): Response
    {
        try {
            return $this->cachedJson($response, 'regions:all', fn() => $this->allRegions());
        } catch (\Exception $e) {
            $this->logger->error("Failed to get regions: " . $e->getMessage());
            $this->sentry->capture($e);
            return $this->error($response, 'Failed to retrieve regions');
        }
    }

    /**
     * @return array{regions: mixed, total_count: int}
     */
    private function allRegions(): array
    {
        $regions = $this->regionRepository->getAllWithEventStats();

        $formattedRegions = $regions->map(fn($region) => [
            'id' => $region->id,
            'organization' => $region->organization,
            'external_id' => $region->external_id,
            'event_count' => (int) $region->event_count,
            'observed_count' => (int) $region->observed_count,
            'prediction_count' => (int) $region->prediction_count,
            'first_seen' => $region->created_at?->format('Y-m-d H:i:s'),
            'last_updated' => $region->updated_at?->format('Y-m-d H:i:s'),
            'latest_event_start' => $region->latest_event_start ? date('Y-m-d H:i:s', (int) $region->latest_event_start) : null,
        ]);

        return [
            'regions' => $formattedRegions,
            'total_count' => count($formattedRegions),
        ];
    }

    /**
     * Get events for a specific region
     */
    public function getByOrganizationAndId(Request $request, Response $response, array $args): Response
    {
        try {
            $organization = strtoupper($args['organization']);
            $externalId = $args['external_id'];

            $region = $this->regionRepository->findByOrganizationAndExternalId($organization, $externalId);

            if (!$region) {
                return $this->error($response, 'Region not found', 404);
            }

            return $this->cachedJson($response, "regions:{$region->id}", function () use ($region) {
                $events = $this->regionRepository->findEvents($region);
                $predictions = $events->filter(fn($event) => $event->isPrediction())->count();
                return [
                    'region' => [
                        'organization' => $region->organization,
                        'external_id' => $region->external_id,
                        'event_count' => $events->count(),
                        'observed_count' => $events->count() - $predictions,
                        'prediction_count' => $predictions,
                    ],
                    'events' => $events->map(fn($event) => $this->enhanceEvent($event)),
                ];
            });

        } catch (\Exception $e) {
            $this->logger->error("Failed to get region events: " . $e->getMessage());
            $this->sentry->capture($e);
            return $this->error($response, 'Failed to retrieve region events');
        }
    }

    /**
     * Serve a JSON response from Redis, where it is kept gzipped; build and
     * store it on a miss.
     *
     * @param Response $response Response to write to
     * @param string   $key      Cache key
     * @param callable $build    Returns the data to encode
     * @return Response
     */
    private function cachedJson(Response $response, string $key, callable $build): Response
    {
        $gzipped = $this->cache->get($key);
        $json = is_string($gzipped) ? gzdecode($gzipped) : false;

        if ($json === false) {
            $json = json_encode($build());
            $this->cache->set($key, gzencode($json), self::CACHE_TTL);
        }

        $response->getBody()->write($json);
        return $response
            ->withHeader('Content-Type', 'application/json')
            ->withHeader('Cache-Control', 'public, max-age=' . self::CACHE_TTL);
    }
}
