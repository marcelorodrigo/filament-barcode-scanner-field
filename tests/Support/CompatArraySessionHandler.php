<?php

namespace Marcelorodrigo\FilamentBarcodeScannerField\Tests\Support;

use Illuminate\Support\InteractsWithTime;
use SessionHandlerInterface;

/**
 * PHP 8.6 warns when a SessionHandlerInterface implementation does not declare
 * create_sid() and validateId(). Those methods become required in PHP 9.0, but
 * Laravel's ArraySessionHandler does not implement them yet, so tests swap in
 * this compatible handler on PHP 8.6+.
 */
class CompatArraySessionHandler implements SessionHandlerInterface
{
    use InteractsWithTime;

    /**
     * The array of stored values.
     *
     * @var array<string, array{data: string, time: int}>
     */
    protected array $storage = [];

    /**
     * Create a new array driven handler instance.
     */
    public function __construct(protected int $minutes) {}

    public function open(string $savePath, string $sessionName): bool
    {
        return true;
    }

    public function close(): bool
    {
        return true;
    }

    public function read(string $sessionId): string | false
    {
        if (! isset($this->storage[$sessionId])) {
            return '';
        }

        $session = $this->storage[$sessionId];

        $expiration = $this->calculateExpiration($this->minutes * 60);

        if (isset($session['time']) && $session['time'] >= $expiration) {
            return $session['data'];
        }

        return '';
    }

    public function write(string $sessionId, string $data): bool
    {
        $this->storage[$sessionId] = [
            'data' => $data,
            'time' => $this->currentTime(),
        ];

        return true;
    }

    public function destroy(string $sessionId): bool
    {
        unset($this->storage[$sessionId]);

        return true;
    }

    public function gc(int $lifetime): int | false
    {
        $expiration = $this->calculateExpiration($lifetime);

        $deletedSessions = 0;

        foreach ($this->storage as $sessionId => $session) {
            if ($session['time'] < $expiration) {
                unset($this->storage[$sessionId]);
                $deletedSessions++;
            }
        }

        return $deletedSessions;
    }

    public function create_sid(): string
    {
        return bin2hex(random_bytes(16));
    }

    public function validateId(string $id): bool
    {
        return isset($this->storage[$id]);
    }

    /**
     * Get the expiration time of the session.
     */
    protected function calculateExpiration(int $seconds): int
    {
        return $this->currentTime() - $seconds;
    }
}
