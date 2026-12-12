<?php

declare(strict_types=1);

namespace Omnider\Laravel\Tests;

use Omnider\Laravel\Client;
use Omnider\Laravel\Exception\OmniderException;
use PHPUnit\Framework\TestCase;

final class ClientTest extends TestCase
{
    public function test_constructs_with_api_key(): void
    {
        $client = new Client('od_test_key');

        $this->assertSame('od_test_key', $client->apiKey());
        $this->assertSame(Client::DEFAULT_BASE_URI, $client->baseUri());
    }

    public function test_rejects_empty_api_key(): void
    {
        $this->expectException(OmniderException::class);
        new Client('');
    }
}
