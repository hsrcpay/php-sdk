<?php

declare(strict_types=1);

namespace Hsrcpay\Tests\E2E;

/**
 * A real HTTP server (`php -S` with `router.php`) that plays scripted replies, so the SDK runs over a real socket
 * with its default Guzzle client.
 */
final class MockServer
{
    /** @var resource */
    private $process;

    private function __construct(public readonly string $baseUrl, private readonly string $dir, mixed $process)
    {
        \assert(\is_resource($process));
        $this->process = $process;
    }

    public static function start(): self
    {
        $dir = sys_get_temp_dir().'/hsrcpay-e2e-'.bin2hex(random_bytes(6));
        if (!mkdir($dir, 0o700) && !is_dir($dir)) {
            throw new \RuntimeException("Cannot create {$dir}");
        }
        $port = self::freePort();
        $command = [\PHP_BINARY, '-S', "127.0.0.1:{$port}", __DIR__.'/router.php'];
        $env = ['HSRCPAY_E2E_DIR' => $dir, 'PATH' => (string) getenv('PATH')];
        $process = proc_open($command, [0 => ['pipe', 'r'], 1 => ['file', $dir.'/server.log', 'a'], 2 => ['file', $dir.'/server.log', 'a']], $pipes, null, $env);
        if (!\is_resource($process)) {
            throw new \RuntimeException('Cannot start php -S');
        }
        $server = new self("http://127.0.0.1:{$port}", $dir, $process);
        $server->script([['status' => 200, 'body' => []]]);
        $server->waitUntilUp($port);

        return $server;
    }

    /**
     * Replaces the scripted replies and clears the request log.
     *
     * @param list<array{status?: int, headers?: array<string, string>, body?: mixed, delay?: float}> $replies
     */
    public function script(array $replies): void
    {
        file_put_contents($this->dir.'/replies.json', json_encode($replies, \JSON_THROW_ON_ERROR | \JSON_UNESCAPED_SLASHES));
        file_put_contents($this->dir.'/cursor', '0');
        file_put_contents($this->dir.'/requests.jsonl', '');
    }

    /**
     * @return list<array{method: string, uri: string, headers: array<string, string>, body: string}>
     */
    public function requests(): array
    {
        $lines = array_filter(explode("\n", (string) file_get_contents($this->dir.'/requests.jsonl')));
        $requests = [];
        foreach ($lines as $line) {
            /** @var array{method: string, uri: string, headers: array<string, string>, body: string} $request */
            $request = json_decode($line, true, 512, \JSON_THROW_ON_ERROR);
            $requests[] = $request;
        }

        return $requests;
    }

    public function stop(): void
    {
        proc_terminate($this->process);
        proc_close($this->process);
        foreach (glob($this->dir.'/*') ?: [] as $file) {
            unlink($file);
        }
        rmdir($this->dir);
    }

    /** A port that was free a moment ago. */
    public static function freePort(): int
    {
        $socket = stream_socket_server('tcp://127.0.0.1:0', $errno, $error);
        if (false === $socket) {
            throw new \RuntimeException("No free port: {$error}");
        }
        $name = (string) stream_socket_get_name($socket, false);
        fclose($socket);

        return (int) substr($name, (int) strrpos($name, ':') + 1);
    }

    private function waitUntilUp(int $port): void
    {
        for ($i = 0; $i < 100; ++$i) {
            $connection = @fsockopen('127.0.0.1', $port, $errno, $error, 0.1);
            if (false !== $connection) {
                fclose($connection);

                return;
            }
            usleep(50_000);
        }
        throw new \RuntimeException('php -S did not start: '.(string) @file_get_contents($this->dir.'/server.log'));
    }
}
