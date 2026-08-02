# Baseball API Client

外部野球APIへ安全にアクセスするための通信基盤です。本Issueでは実際のAPIプロバイダー連携やDB保存は行わず、差し替え可能な境界とHTTP実装を用意します。

## Architecture

```mermaid
flowchart TD
    Controller[Controller]
    Service[Application Service]
    Interface[BaseballApiInterface]
    Client[BaseballApiClient]
    Fake[FakeBaseballApiClient]
    Http[Laravel HTTP Client]
    External[External Baseball API]

    Controller --> Service
    Service --> Interface
    Interface --> Client
    Interface --> Fake
    Client --> Http
    Http --> External
```

Controller から直接 HTTP 通信は行わず、Service 層から `BaseballApiInterface` を利用します。APIプロバイダーを変更する場合は Interface の実装を差し替えます。

## Config

設定ファイルは `backend/config/baseball-api.php` です。

| Env | Default | Description |
|---|---|---|
| BASEBALL_API_DRIVER | http | `http` または `fake` |
| BASEBALL_API_BASE_URL | https://example.com/baseball-api | API Base URL |
| BASEBALL_API_KEY | | API key |
| BASEBALL_API_KEY_HEADER | X-API-Key | API key header name |
| BASEBALL_API_TIMEOUT | 10 | Request timeout seconds |
| BASEBALL_API_RETRY_TIMES | 2 | Retry attempts |
| BASEBALL_API_RETRY_SLEEP_MILLISECONDS | 100 | Retry sleep milliseconds |

APIキーは `.env` のみで管理し、リポジトリへ実値をコミットしません。

## Interface

`App\Contracts\BaseballApiInterface` が外部APIアクセスの境界です。

- `getGames(array $query = [])`
- `getGame(string $externalId)`
- `getTeams()`
- `getStandings(array $query = [])`

各メソッドは `App\DTO\BaseballApi\BaseballApiResponse` を返します。詳細なDTO変換は今後のAPIレスポンス仕様確定後に拡張します。

## Fake Client

テストや外部API未接続の開発では Fake 実装を使えます。

```env
BASEBALL_API_DRIVER=fake
```

Service Provider は `BASEBALL_API_DRIVER` に応じて `BaseballApiClient` または `FakeBaseballApiClient` を `BaseballApiInterface` へバインドします。
