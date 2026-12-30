<?php

namespace RateLimit;

/** Token buckets by key, refilled continuously up to their capacity. */
final class TokenBucketStore
{
    /** @var \Closure(): float */
    private \Closure $clock;

    /** @param array<string, array{tokens: float, at: float}> $buckets */
    public function __construct(
        private readonly int $capacity,
        private readonly float $refillPerSecond,
        ?\Closure $clock = null,
        private array $buckets = [],
    ) {
        $this->clock = $clock ?? static fn (): float => microtime(true);
    }

    /** @return array<string, array{tokens: float, at: float}> */
    public function buckets(): array
    {
        return $this->buckets;
    }

    public function take(string $key, int $cost = 1): bool
    {
        $tokens = $this->refilled($key);
        if ($tokens < $cost) {
            return false;
        }
        $this->buckets[$key]['tokens'] = $tokens - $cost;

        return true;
    }

    public function remaining(string $key): int
    {
        return (int) floor($this->refilled($key));
    }

    private function refilled(string $key): float
    {
        $now = ($this->clock)();
        $bucket = $this->buckets[$key] ?? ['tokens' => (float) $this->capacity, 'at' => $now];
        $tokens = min($this->capacity, $bucket['tokens'] + ($now - $bucket['at']) * $this->refillPerSecond);
        $this->buckets[$key] = ['tokens' => $tokens, 'at' => $now];

        return $tokens;
    }
}
