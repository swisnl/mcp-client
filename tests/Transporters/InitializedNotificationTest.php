<?php

namespace Swis\McpClient\Tests\Transporters;

use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ResponseInterface;
use Psr\Log\AbstractLogger;
use React\Http\Message\Response;
use React\Promise\PromiseInterface;

use function React\Promise\reject;
use function React\Promise\resolve;
use function React\Promise\set_rejection_handler;

use Swis\McpClient\EventDispatcher;
use Swis\McpClient\Requests\InitializedNotificationRequest;
use Swis\McpClient\Requests\InitializeRequest;
use Swis\McpClient\Requests\RequestInterface;
use Swis\McpClient\Transporters\StreamableHttpTransporter;

class InitializedNotificationTest extends TestCase
{
    public function testInitializedNotificationIsSerializedWithoutId(): void
    {
        $data = json_decode(json_encode(new InitializedNotificationRequest(), JSON_THROW_ON_ERROR), true);

        $this->assertSame(['jsonrpc' => '2.0', 'method' => 'notifications/initialized'], $data);
    }

    public function testFailedInitializedNotificationIsLoggedInsteadOfLeftUnhandled(): void
    {
        $logger = new class () extends AbstractLogger {
            /** @var list<array{string, string}> */
            public array $records = [];

            public function log($level, \Stringable|string $message, array $context = []): void
            {
                $this->records[] = [(string) $level, (string) $message];
            }
        };

        $transporter = new class ('https://example.com/mcp', $logger) extends StreamableHttpTransporter {
            protected function doSendRequest(RequestInterface $request): PromiseInterface
            {
                if ($request instanceof InitializedNotificationRequest) {
                    return reject(new \RuntimeException('HTTP status code 404 (Not Found)'));
                }

                if ($request instanceof InitializeRequest) {
                    return resolve($this->initializeResponse());
                }

                throw new \LogicException('Unexpected request ' . $request->getMethod());
            }

            private function initializeResponse(): ResponseInterface
            {
                return new Response(200, ['Content-Type' => 'application/json'], json_encode([
                    'serverInfo' => ['name' => 'Mock Server', 'version' => '1.0.0'],
                    'protocolVersion' => '2025-03-26',
                    'capabilities' => [],
                ], JSON_THROW_ON_ERROR));
            }
        };

        $unhandled = [];
        $previous = set_rejection_handler(function (\Throwable $e) use (&$unhandled): void {
            $unhandled[] = $e;
        });

        try {
            $transporter->initializeConnection(new EventDispatcher(), [], [], '2025-03-26');
            unset($transporter);
            gc_collect_cycles();
        } finally {
            set_rejection_handler($previous);
        }

        $this->assertSame([], $unhandled);
        $this->assertContains(['warning', 'MCP initialized notification failed'], $logger->records);
    }
}
