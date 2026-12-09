<?php

declare(strict_types=1);

namespace Commet\Tests;

use Commet\Exceptions\ApiException;
use Commet\HttpClient;
use Commet\Models\FeatureAccessFallback;
use Commet\Models\FeatureAccessVariant1;
use Commet\Models\UsageCheckFallback;
use Commet\Resources\FeatureAccessResource;
use Commet\Resources\UsageResource;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;

class AccessCheckFallbackTest extends TestCase
{
    /** @var list<array<string, mixed>> */
    private array $history = [];

    /**
     * @param list<Response|callable(RequestInterface): \Throwable> $responses
     */
    private function httpWithResponses(array $responses, int $retries = 0): HttpClient
    {
        $stack = HandlerStack::create(new MockHandler($responses));
        $this->history = [];
        $stack->push(Middleware::history($this->history));
        return new HttpClient('ck_test_123', retries: $retries, handler: $stack);
    }

    private function jsonResponse(mixed $data, int $status = 200): Response
    {
        return new Response(
            $status,
            ['Content-Type' => 'application/json'],
            json_encode($data, JSON_THROW_ON_ERROR),
        );
    }

    public function testUsageCheckGrantsAccessWithTheDefaultQuantityOnA5xx(): void
    {
        $usage = new UsageResource($this->httpWithResponses([
            $this->jsonResponse(['error' => ['type' => 'internal_error', 'code' => 'service_unavailable']], 503),
        ]));

        $check = $usage->check(customerId: 'cus_1', featureCode: 'api_calls');

        $this->assertEquals(
            new UsageCheckFallback(allowed: true, fallback: true, featureCode: 'api_calls', quantity: 1),
            $check,
        );
    }

    public function testUsageCheckKeepsTheQuantitySentWhenTheNetworkFails(): void
    {
        $usage = new UsageResource($this->httpWithResponses([
            fn(RequestInterface $request) => new RequestException('cURL error 56: Connection reset by peer', $request),
        ]));

        $check = $usage->check(customerId: 'cus_1', featureCode: 'api_calls', quantity: 5);

        $this->assertEquals(
            new UsageCheckFallback(allowed: true, fallback: true, featureCode: 'api_calls', quantity: 5),
            $check,
        );
    }

    public function testFeatureAccessGetGrantsAccessOnATimeoutAndOnA5xxWithoutJson(): void
    {
        $featureAccess = new FeatureAccessResource($this->httpWithResponses([
            fn(RequestInterface $request) => new ConnectException('cURL error 28: Operation timed out', $request),
            new Response(502, ['Content-Type' => 'text/html'], '<html>Bad gateway</html>'),
        ]));

        $afterTimeout = $featureAccess->get(code: 'seats', customerId: 'cus_1');
        $afterBadGateway = $featureAccess->get(code: 'seats', customerId: 'cus_1');

        $expected = new FeatureAccessFallback(allowed: true, fallback: true, code: 'seats');
        $this->assertEquals($expected, $afterTimeout);
        $this->assertEquals($expected, $afterBadGateway);
    }

    public function testRetriesBeforeAnsweringWithTheFallback(): void
    {
        $unavailable = ['error' => ['code' => 'service_unavailable']];
        $usage = new UsageResource($this->httpWithResponses([
            $this->jsonResponse($unavailable, 503),
            $this->jsonResponse($unavailable, 503),
        ], retries: 1));

        $check = $usage->check(customerId: 'cus_1', featureCode: 'api_calls');

        $this->assertInstanceOf(UsageCheckFallback::class, $check);
        $this->assertCount(2, $this->history);
    }

    public function testA4xxIsAnAnswerAndThrows(): void
    {
        $featureAccess = new FeatureAccessResource($this->httpWithResponses([
            $this->jsonResponse(['error' => ['type' => 'invalid_request_error', 'code' => 'not_found']], 404),
        ]));

        try {
            $featureAccess->get(code: 'seats', customerId: 'cus_missing');
            self::fail('Expected an API exception');
        } catch (ApiException $exception) {
            $this->assertSame(404, $exception->statusCode);
        }
    }

    public function testReturnsTheApiAnswerWhenCommetAnswers(): void
    {
        $featureAccess = new FeatureAccessResource($this->httpWithResponses([
            $this->jsonResponse([
                'code' => 'dark_mode',
                'name' => 'Dark mode',
                'type' => 'boolean',
                'allowed' => false,
                'enabled' => false,
                'object' => 'feature',
                'livemode' => false,
            ]),
        ]));

        $access = $featureAccess->get(code: 'dark_mode', customerId: 'cus_1');

        $this->assertInstanceOf(FeatureAccessVariant1::class, $access);
        $this->assertFalse($access->allowed);
        $this->assertSame('dark_mode', $access->code);
    }
}
