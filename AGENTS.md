# Agent notes — omniderlaravel

## Amaç

Packagist paketi **`omnider/laravel`**: Laravel 11/12 uygulamaları için Omnider REST SDK (service provider, config, facade, DI). **Kendi HTTP client’ını içerir**; `omnider/php`’ye bağımlı değildir.

## Bağımsızlık

- `omnider/php` require / path repository / `use Omnider\Client` **yasak**.
- Namespace: yalnızca `Omnider\Laravel\…`.
- Davranış PHP SDK ile aynı API’ye hitap eder; kod kopyası / ayrı implementasyon.

## Kimlik

| | |
|--|--|
| Packagist | `omnider/laravel` |
| Namespace | `Omnider\Laravel\` |
| PHP | `^8.2` |
| Laravel | `^11` \|\| `^12` (`illuminate/support`) |
| Config | `config/omnider.php` → `OMNIDER_API_KEY`, `OMNIDER_BASE_URI` |
| Base URI default | `https://rest.omnider.com` (string literal in config; PHP class constant’a bağlama) |

## Superpowers

Orta/büyük işlerde brainstorm → plan → TDD. Küçük fix’te atlanabilir.

## Kaynak gerçek

- `omniderweb2` API reference
- `omniderrest/routes/` + controllers

## Hedef klasör yapısı

```
omniderlaravel/
  config/omnider.php
  src/
    Client.php
    OmniderServiceProvider.php
    Facades/Omnider.php
    Http/HttpClient.php
    Exception/…
    Resource/…                 # Contacts, Conversations, Emails, …
  tests/
  composer.json
  README.md
  AGENTS.md
```

## Responses (v1)

- JSON → **PHP `array`**.
- DTO katmanı yok.
- Facade / DI `Omnider\Laravel\Client` döner; resource metodları array döner.

```php
use Omnider\Laravel\Facades\Omnider;

$payload = Omnider::contacts()->list();
```

## Resource sırası

Http/Auth/Errors → Contacts → Conversations (+ send) → Emails → kalan route grupları.

## Laravel kuralları

- Config publish tag: `omnider-config`.
- Provider + facade `composer.json` `extra.laravel` altında.
- Config default’larında kardeş paket class referansı kullanma.
- Form Request / Eloquent bu paketin işi değil; sadece API client.

## Commit

Kullanıcı istemeden commit/push yok.

## Integration tests

- Secrets: gitignored `.env` (see `.env.example`). Never commit tokens.
- Vars: `OMNIDER_BASE_URI`, `OMNIDER_API_TOKEN`, `OMNIDER_REFRESH_TOKEN`.
- Live tests skip when those vars are unset.
