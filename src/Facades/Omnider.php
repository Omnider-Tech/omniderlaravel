<?php

declare(strict_types=1);

namespace Omnider\Laravel\Facades;

use Illuminate\Support\Facades\Facade;
use Omnider\Laravel\Client;
use Omnider\Laravel\Resource\Contacts;

/**
 * @method static string apiKey()
 * @method static string baseUri()
 * @method static Contacts contacts()
 *
 * @see \Omnider\Laravel\Client
 */
final class Omnider extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return Client::class;
    }
}
