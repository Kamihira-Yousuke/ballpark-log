# Ballpark Log Backend

Laravel 13 の REST API アプリケーションです。

## Endpoint

- `GET /api/v1/health`

レスポンスには API の状態と DB 接続チェックを含めます。

## Commands

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan test
```
