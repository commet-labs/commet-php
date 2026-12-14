<?php

declare(strict_types=1);

namespace Commet\Tests;

use Commet\Exceptions\ApiException;
use Commet\HttpClient;
use Commet\Resources\CreditPacksResource;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;

class CreditPacksTest extends TestCase
{
    /** @var list<array<string, mixed>> */
    private array $history = [];

    /**
     * @param list<Response> $responses
     */
    private function creditPacksWithResponses(array $responses): CreditPacksResource
    {
        $stack = HandlerStack::create(new MockHandler($responses));
        $this->history = [];
        $stack->push(Middleware::history($this->history));
        $http = new HttpClient('ck_test_123', handler: $stack);
        return new CreditPacksResource($http);
    }

    private function response(mixed $data, int $status = 200): Response
    {
        return new Response($status, ['Content-Type' => 'application/json'], json_encode($data, JSON_THROW_ON_ERROR));
    }

    public function testCreateSendsNoFieldsAndThrowsEndpointDeprecated(): void
    {
        $creditPacks = $this->creditPacksWithResponses([
            $this->response(['error' => [
                'type' => 'not_found_error',
                'code' => 'endpoint_deprecated',
                'message' => 'This endpoint is no longer available.',
            ]], 410),
        ]);

        try {
            $creditPacks->create();
            self::fail('Expected an API exception');
        } catch (ApiException $exception) {
            $this->assertSame(410, $exception->statusCode);
            $this->assertSame('endpoint_deprecated', $exception->errorCode);
        }

        $this->assertSame('', (string) $this->history[0]['request']->getBody());
    }

    public function testListReturnsTheAlwaysEmptyList(): void
    {
        $creditPacks = $this->creditPacksWithResponses([
            $this->response(['object' => 'list', 'data' => [], 'has_more' => false]),
        ]);

        $result = $creditPacks->list();

        $this->assertSame([], $result->data);
    }
}
