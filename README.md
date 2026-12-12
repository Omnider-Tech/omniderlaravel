# omnider/laravel

Official Laravel SDK for the Omnider REST API.

Self-contained package (service provider, config, facade, DI). Namespace: `Omnider\Laravel\`.

## Requirements

- PHP **8.2+**
- Laravel **11** or **12**
- Composer 2

## Install

```bash
composer require omnider/laravel
```

Publish config (optional):

```bash
php artisan vendor:publish --tag=omnider-config
```

## Environment

```env
OMNIDER_API_KEY=od_...
# OMNIDER_BASE_URI=https://rest.omnider.com
# OMNIDER_TIMEOUT=30
```

## Usage

```php
use Omnider\Laravel\Facades\Omnider;
use Omnider\Laravel\Client;

// Facade
$list = Omnider::contacts()->list(['page' => 1, 'search' => 'Ayşe']);
$found = Omnider::contacts()->find(['phone' => '905551112233']);

// DI
public function __construct(private Client $omnider) {}

$this->omnider->contacts()->create([
    'channel_id' => '...',
    'phone' => '905551112233',
    'name' => 'Ayşe Yılmaz',
]);
```

Auth: `Authorization: Bearer` + `X-API-Token`. Responses are associative arrays (`data` / `meta` envelope).

## Contacts API surface

| Method | HTTP |
|--------|------|
| `contacts()->list` | `GET /contacts` |
| `contacts()->find` | `GET /contacts/find` |
| `contacts()->retrieve` | `GET /contacts/:id` |
| `contacts()->create` | `POST /contacts` |
| `contacts()->capture` | `POST /contacts/capture` |
| `contacts()->update` | `PUT /contacts/:id` |
| `contacts()->upsert` | `PUT /contacts/update` |


## Catalog resources (GET)

| Method | HTTP |
|--------|------|
| `labels()->list` | `GET /labels` |
| `departments()->list` | `GET /departments` |
| `agents()->list` | `GET /agents` |
| `templates()->list` / `retrieve` | `GET /templates`, `GET /templates/:id` |
| `whatsappTemplates()->list` / `retrieve` | `GET /whatsapp-templates`, `GET /whatsapp-templates/:id` |

## Develop

```bash
composer install
composer test
```

## Package

| Field | Value |
|-------|-------|
| Packagist | `omnider/laravel` |
| Namespace | `Omnider\Laravel\` |
| License | MIT |

## OAuth (Authorization Code + PKCE)

```text
createAuthorizationUrl / create_authorization_url  → GET /oauth/authorize (URL + PKCE)
exchangeCode / exchange_code                       → POST /oauth/token (authorization_code)
refresh                                            → POST /oauth/token (refresh_token)
```

Empty API key is allowed to bootstrap OAuth. Store `code_verifier` and `state` until the callback; then call `exchangeCode`.

`campaigns.list` → `GET /campaigns` (`page`, `search`, `channel_id`, `status`, `is_active`).

`channels.list` / `connection` → `GET /channels`, `GET /channels/:id/connection`.

`appointments.availability` / `create` / `retrieve` / `cancel` → `GET /appointments/availability`, `POST /appointments`, `GET /appointments/:id`, `PATCH /appointments/:id`.

`calls.list` / `retrieve` / `dial` → `GET /calls`, `GET /calls/:id`, `POST /calls/dial`.

`messages.status` → `GET /messages/:id/status`.

`emails.list` / `find` / `messages` / `send` / `reply` / `status` → `GET /emails`, `GET /emails/find`, `GET /emails/:id/messages`, `POST /emails/send`, `POST /emails/:conversationId/reply`, `GET /emails/:id/status`.

`conversations.list` / `find` / `messages` / `send` / `assign` / `close` / `reopen` / `addLabel` / `removeLabel` → `GET /conversations`, `GET /conversations/find`, `GET /conversations/:id/messages`, `POST /conversations/send`, `PATCH /conversations/:id/assign`, `PATCH /conversations/:id/close`, `PATCH /conversations/:id/reopen`, `PUT /conversations/:id/labels/:labelId`, `DELETE /conversations/:id/labels/:labelId`.
