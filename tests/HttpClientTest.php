<?php

declare(strict_types=1);

namespace Commet\Tests;

use Commet\Exceptions\ApiException;
use Commet\HttpClient;
use Commet\Models\CreateApiKeyParamsPermissions;
use Commet\Models\CreateCustomerParamsAddress;
use Commet\Models\CreateOfferParamsPhasesItem;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Uri;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;

class HttpClientTest extends TestCase
{
    public function testBaseUrlComesFromTheOptionThenTheEnvironmentThenProduction(): void
    {
        $this->assertSame(
            'http://127.0.0.1:4000',
            HttpClient::resolveBaseUrl('http://127.0.0.1:4000/ignored', 'http://localhost:3015'),
        );
        $this->assertSame('http://localhost:3015', HttpClient::resolveBaseUrl(null, 'http://localhost:3015/'));
        $this->assertSame('https://commet.co', HttpClient::resolveBaseUrl(null, null));

        $this->expectException(\InvalidArgumentException::class);
        HttpClient::resolveBaseUrl('localhost:3015', null);
    }

    public function testRequestSerializationPreservesPermissionsAndRequiredNull(): void
    {
        $permissions = new CreateApiKeyParamsPermissions(
            planGroup: ['read'], creditPack: ['write'], promoCode: ['read', 'write'],
            marketGroup: ['read'], testClock: ['write'], apiKey: ['read'],
        );
        $body = HttpClient::buildBody(['expires_in_days' => 30, 'permissions' => $permissions]);
        $body['duration_days'] = null;
        $body['address'] = new CreateCustomerParamsAddress('Main', 'City', '123', 'US');
        $body['phases'] = [new CreateOfferParamsPhasesItem(
            type: 'percentage', durationCycles: null, durationInterval: 'month', percentage: 0,
        )];
        $encoded = json_encode(HttpClient::convertKeys($body, [HttpClient::class, 'toCamelCase']), JSON_THROW_ON_ERROR);
        $actual = json_decode($encoded, true, 512, JSON_THROW_ON_ERROR);
        $this->assertSame([
            'plan_group' => ['read'], 'credit_pack' => ['write'], 'promo_code' => ['read', 'write'],
            'market_group' => ['read'], 'test_clock' => ['write'], 'api_key' => ['read'],
        ], $actual['permissions']);
        $this->assertSame(30, $actual['expiresInDays']);
        $this->assertArrayHasKey('durationDays', $actual);
        $this->assertNull($actual['durationDays']);
        $this->assertSame(['line1' => 'Main', 'city' => 'City', 'postalCode' => '123', 'country' => 'US'], $actual['address']);
        $this->assertArrayHasKey('durationCycles', $actual['phases'][0]);
        $this->assertNull($actual['phases'][0]['durationCycles']);
        $this->assertSame(0, $actual['phases'][0]['percentage']);
        $this->assertSame('{"permissions":{}}', json_encode(['permissions' => new CreateApiKeyParamsPermissions()], JSON_THROW_ON_ERROR));
        $this->assertArrayNotHasKey('permissions', HttpClient::buildBody(['permissions' => null]));
    }

    public function testToCamelCaseBasic(): void
    {
        $this->assertSame('customerName', HttpClient::toCamelCase('customer_name'));
    }

    public function testToCamelCaseSingleWord(): void
    {
        $this->assertSame('name', HttpClient::toCamelCase('name'));
    }

    public function testToCamelCaseMultipleUnderscores(): void
    {
        $this->assertSame('billingDayOfMonth', HttpClient::toCamelCase('billing_day_of_month'));
    }

    public function testToSnakeCaseBasic(): void
    {
        $this->assertSame('customer_name', HttpClient::toSnakeCase('customerName'));
    }

    public function testToSnakeCaseSingleWord(): void
    {
        $this->assertSame('name', HttpClient::toSnakeCase('name'));
    }

    public function testToSnakeCaseMultipleWords(): void
    {
        $this->assertSame('billing_day_of_month', HttpClient::toSnakeCase('billingDayOfMonth'));
    }

    public function testToSnakeCaseConsecutiveCapitals(): void
    {
        $this->assertSame('api_key', HttpClient::toSnakeCase('APIKey'));
    }

    public function testToSnakeCaseAlreadySnakeCase(): void
    {
        $this->assertSame('already_snake', HttpClient::toSnakeCase('already_snake'));
    }

    public function testConvertKeysRecursive(): void
    {
        $input = [
            'customerName' => 'John',
            'billingAddress' => [
                'lineOne' => '123 Main St',
                'postalCode' => '12345',
            ],
        ];

        $result = HttpClient::convertKeys($input, [HttpClient::class, 'toSnakeCase']);

        $this->assertSame('John', $result['customer_name']);
        $this->assertSame('123 Main St', $result['billing_address']['line_one']);
        $this->assertSame('12345', $result['billing_address']['postal_code']);
    }

    public function testConvertKeysWithIndexedArray(): void
    {
        $input = [
            ['itemName' => 'Widget'],
            ['itemName' => 'Gadget'],
        ];

        $result = HttpClient::convertKeys($input, [HttpClient::class, 'toSnakeCase']);

        $this->assertSame('Widget', $result[0]['item_name']);
        $this->assertSame('Gadget', $result[1]['item_name']);
    }

    public function testConvertKeysScalarPassthrough(): void
    {
        $this->assertSame('hello', HttpClient::convertKeys('hello', [HttpClient::class, 'toSnakeCase']));
        $this->assertSame(42, HttpClient::convertKeys(42, [HttpClient::class, 'toSnakeCase']));
        $this->assertNull(HttpClient::convertKeys(null, [HttpClient::class, 'toSnakeCase']));
    }

    public function testBuildBodyFiltersNulls(): void
    {
        $result = HttpClient::buildBody([
            'name' => 'John',
            'email' => null,
            'domain' => 'example.com',
            'language' => null,
        ]);

        $this->assertSame(['name' => 'John', 'domain' => 'example.com'], $result);
    }

    public function testBuildBodyKeepsFalsyValues(): void
    {
        $result = HttpClient::buildBody([
            'name' => '',
            'count' => 0,
            'active' => false,
            'missing' => null,
        ]);

        $this->assertSame(['name' => '', 'count' => 0, 'active' => false], $result);
    }

    public function testErrorPreservesZeroRequestIdFromHttpHeader(): void
    {
        $server = stream_socket_server('tcp://127.0.0.1:0', $errorCode, $errorMessage);
        $this->assertIsResource($server, $errorMessage);
        $address = stream_socket_get_name($server, false);
        $this->assertIsString($address);

        $processId = pcntl_fork();
        $this->assertNotSame(-1, $processId);
        if ($processId === 0) {
            $connection = stream_socket_accept($server, 5);
            if ($connection === false) {
                exit(1);
            }
            stream_get_line($connection, 8192, "\r\n\r\n");
            $body = '{"success":false,"code":"not_found","message":"Customer not found"}';
            fwrite(
                $connection,
                "HTTP/1.1 400 Bad Request\r\n"
                    . "Content-Type: application/json\r\n"
                    . "x-request-id: 0\r\n"
                    . 'Content-Length: ' . strlen($body) . "\r\n"
                    . "Connection: close\r\n\r\n"
                    . $body,
            );
            fclose($connection);
            fclose($server);
            exit(0);
        }

        fclose($server);
        $handler = HandlerStack::create();
        $handler->push(Middleware::mapRequest(
            static fn(RequestInterface $request): RequestInterface => $request->withUri(
                new Uri("http://{$address}{$request->getUri()->getPath()}"),
            ),
        ));
        $http = new HttpClient('ck_test_123', retries: 0, handler: $handler);

        try {
            try {
                $http->get('customers/cus_123');
                self::fail('Expected an API exception');
            } catch (ApiException $exception) {
                $this->assertSame('0', $exception->requestId);
            }
        } finally {
            pcntl_waitpid($processId, $status);
            $this->assertSame(0, pcntl_wexitstatus($status));
        }
    }
}
