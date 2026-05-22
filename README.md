# OLX Price Tracker

Tracks the price of an OLX.ua listing and emails subscribers when it changes.

Laravel 12 / PHP 8.3, runs in Docker.

## How it works

```mermaid
flowchart TD
    subgraph Subscribe
      U[User] -->|POST /api/subscriptions  or  web form| C[SubscriptionController]
      C --> SS[SubscriptionService]
      SS -->|firstOrCreate by url_hash| L[(listings)]
      SS -->|create + verification_token| S[(subscriptions)]
      SS -->|queued mail| CN[ConfirmSubscriptionNotification]
      CN -->|confirmation link| U
      U -->|GET /subscriptions/confirm/token| CF[email_verified_at is set]
    end
    subgraph Tracking
      SCH[Scheduler: olx:check-prices hourly] --> CMD[CheckListingPricesCommand]
      CMD -->|trackable listings only, 1 job each| J[CheckListingPriceJob]
      J --> LC[ListingChecker]
      LC --> OC[OlxClient: HTTP GET] --> OLX[(OLX.ua)]
      LC --> OP[OlxPriceParser]
      LC -->|price changed| PC[(price_changes)]
      LC -->|notify confirmed subscribers| PN[PriceChangedNotification] --> MH[Mailhog]
    end
```

- **Subscribe** — the user sends a listing URL and an email. The service saves the listing and the subscription, then emails a confirmation link.
- **Confirm** — the user clicks the link. Only confirmed emails receive price alerts.
- **Track** — every hour the service checks the price of each listing. If it changed, confirmed subscribers get an email.

If several users subscribe to the same listing, the price is still checked once: each listing is stored once (unique `url_hash`), and the checker iterates listings, not subscriptions.

## Run

```bash
cp .env.example .env
docker compose up -d --build
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate
```

- App and API — http://localhost:8080
- Sent emails (Mailhog) — http://localhost:8025

The `queue` and `scheduler` containers start automatically.

## API

`POST /api/subscriptions` — subscribe. Fields: `url`, `email`.

```bash
curl -X POST http://localhost:8080/api/subscriptions \
  -H 'Accept: application/json' \
  -d 'url=https://www.olx.ua/d/uk/obyavlenie/example-ID10hoyE.html' \
  -d 'email=buyer@example.com'
```

There is also a web form at http://localhost:8080.

## Getting the price

The price is read from the listing's HTML page (the `og:title` / `<title>` meta tags, which always contain the price).

The alternative is to reverse-engineer the OLX mobile API — it returns cleaner JSON, but it is undocumented and unstable. HTML parsing was chosen: it needs no keys and was verified on live listings.

## Tests

```bash
docker compose exec app php artisan test
```

32 tests, ~86% coverage.
