<?php

declare(strict_types=1);

namespace App\Domain\Map;

use App\Models\PathEdge;
use App\Models\PathNode;
use RuntimeException;
use SplPriorityQueue;

class ShortestPathFinder
{
    private const METERS_PER_PIXEL = 0.4;

    private const WALKING_METERS_PER_MINUTE = 60.0;

    /** @var array<int, Coordinate> */
    private array $nodeCoordinates = [];

    /** @var array<int, array<int, float>> */
    private array $adjacency = [];

    /**
     * @param  iterable<int, PathNode>  $nodes
     * @param  iterable<int, PathEdge>  $edges
     */
    public function __construct(iterable $nodes, iterable $edges)
    {
        foreach ($nodes as $node) {
            $this->nodeCoordinates[$node->id] = new Coordinate($node->pos_x, $node->pos_y);
            $this->adjacency[$node->id] = [];
        }

        foreach ($edges as $edge) {
            $fromId = $edge->from_node_id;
            $toId = $edge->to_node_id;

            if (! isset($this->nodeCoordinates[$fromId], $this->nodeCoordinates[$toId])) {
                continue;
            }

            $weight = $this->nodeCoordinates[$fromId]->distanceTo($this->nodeCoordinates[$toId]);
            $this->adjacency[$fromId][$toId] = $weight;

            if ($edge->is_bidirectional) {
                $this->adjacency[$toId][$fromId] = $weight;
            }
        }
    }

    public static function fromDatabase(): self
    {
        return new self(PathNode::all(), PathEdge::all());
    }

    public function find(Coordinate $origin, Coordinate $destination): RouteResult
    {
        if ($this->nodeCoordinates === []) {
            throw new RuntimeException('Cannot compute route because the path graph has no nodes.');
        }

        $startNodeId = $this->findNearestNodeId($origin);
        $endNodeId = $this->findNearestNodeId($destination);
        $nodePath = $this->dijkstra($startNodeId, $endNodeId);

        $waypoints = [$origin];

        foreach ($nodePath as $nodeId) {
            $coord = $this->nodeCoordinates[$nodeId];
            if (! $waypoints[array_key_last($waypoints)]->equals($coord)) {
                $waypoints[] = $coord;
            }
        }

        if (! $waypoints[array_key_last($waypoints)]->equals($destination)) {
            $waypoints[] = $destination;
        }

        $totalDistance = $this->calculateTotalDistance($waypoints);
        $estimatedMinutes = max(
            1,
            (int) ceil(($totalDistance * self::METERS_PER_PIXEL) / self::WALKING_METERS_PER_MINUTE),
        );

        return new RouteResult($waypoints, $totalDistance, $estimatedMinutes);
    }

    private function findNearestNodeId(Coordinate $target): int
    {
        $nearestId = null;
        $minDistance = INF;

        foreach ($this->nodeCoordinates as $nodeId => $coordinate) {
            $distance = $target->distanceTo($coordinate);
            if ($distance < $minDistance) {
                $minDistance = $distance;
                $nearestId = $nodeId;
            }
        }

        if ($nearestId === null) {
            throw new RuntimeException('Unable to determine nearest path node.');
        }

        return $nearestId;
    }

    /**
     * @return list<int>
     */
    private function dijkstra(int $startId, int $endId): array
    {
        /** @var array<int, float> $distances */
        $distances = array_fill_keys(array_keys($this->nodeCoordinates), INF);
        /** @var array<int, int> $previous */
        $previous = [];

        $distances[$startId] = 0.0;

        // SplPriorityQueue is a max-heap; negate distances so the shortest frontier pops first.
        $queue = new SplPriorityQueue;
        $queue->setExtractFlags(SplPriorityQueue::EXTR_BOTH);
        $queue->insert($startId, 0.0);

        while (! $queue->isEmpty()) {
            /** @var array{data: int, priority: float} $entry */
            $entry = $queue->extract();
            $currentId = $entry['data'];
            $currentDistance = -$entry['priority'];

            if ($currentDistance > $distances[$currentId]) {
                continue;
            }

            if ($currentId === $endId) {
                break;
            }

            foreach ($this->adjacency[$currentId] as $neighborId => $weight) {
                $candidateDistance = $currentDistance + $weight;

                if ($candidateDistance < $distances[$neighborId]) {
                    $distances[$neighborId] = $candidateDistance;
                    $previous[$neighborId] = $currentId;
                    $queue->insert($neighborId, -$candidateDistance);
                }
            }
        }

        if ($distances[$endId] === INF) {
            throw new RuntimeException("No connected path found between node {$startId} and node {$endId}.");
        }

        $path = [];
        $cursor = $endId;

        while (true) {
            $path[] = $cursor;
            if ($cursor === $startId) {
                break;
            }
            $cursor = $previous[$cursor];
        }

        return array_reverse($path);
    }

    /**
     * @param  list<Coordinate>  $waypoints
     */
    private function calculateTotalDistance(array $waypoints): float
    {
        $total = 0.0;
        $count = count($waypoints);

        for ($i = 0; $i < $count - 1; $i++) {
            $total += $waypoints[$i]->distanceTo($waypoints[$i + 1]);
        }

        return $total;
    }
}
