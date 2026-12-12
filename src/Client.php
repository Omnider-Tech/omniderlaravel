<?php

declare(strict_types=1);

namespace Omnider\Laravel;

use GuzzleHttp\Client as GuzzleClient;
use Omnider\Laravel\Http\HttpClient;
use Omnider\Laravel\Resource\Contacts;
use Omnider\Laravel\Resource\OAuth;

/**
 * Omnider REST API client for Laravel.
 *
 * Self-contained Laravel package client.
 */
final class Client
{
    public const DEFAULT_BASE_URI = 'https://rest.omnider.com';

    private string $apiKey;

    private string $baseUri;

    private HttpClient $http;

    private ?Contacts $contacts = null;

    private ?OAuth $oauth = null;

    /**
     * @param array{base_uri?: string, timeout?: float, guzzle?: GuzzleClient} $options
     */
    public function __construct(string $apiKey = '', array $options = [])
    {
        $this->apiKey = $apiKey;
        $this->baseUri = rtrim($options['base_uri'] ?? self::DEFAULT_BASE_URI, '/');

        $httpOptions = [
            'timeout' => $options['timeout'] ?? 30.0,
        ];
        if (isset($options['guzzle'])) {
            $httpOptions['guzzle'] = $options['guzzle'];
        }

        $this->http = new HttpClient($this->baseUri, $this->apiKey, $httpOptions);
    }

    public function apiKey(): string
    {
        return $this->apiKey;
    }

    public function baseUri(): string
    {
        return $this->baseUri;
    }

    public function contacts(): Contacts
    {
        return $this->contacts ??= new Contacts($this->http);
    }

    public function oauth(): OAuth
    {
        return $this->oauth ??= new OAuth($this->http);
    }
}
