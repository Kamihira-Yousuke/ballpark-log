# Game Schedule Import

外部野球APIの試合予定レスポンスを内部DTOへ変換し、`games` テーブルへ同期する流れです。

## Flow

```mermaid
flowchart TD
    Command[baseball:import-games]
    Service[GameScheduleImportService]
    Api[BaseballApiInterface::getGames]
    Mapper[BaseballApiGameMapper]
    DTO[ExternalGameData]
    Master[Team / Stadium matching]
    Game[games table]
    Result[GameScheduleImportResult]

    Command --> Service
    Service --> Api
    Api --> Mapper
    Mapper --> DTO
    DTO --> Master
    Master --> Game
    Service --> Result
```

`GameScheduleImportService` は1試合単位で処理します。一部の試合データが不正でも、他の試合までロールバックしません。

## External Response Mapping

| External field | DTO field | Note |
|---|---|---|
| `external_id` / `id` | `externalId` | `games.external_id` として同期の一意識別子に利用 |
| `home_team.external_id` / `home_team_external_id` | `homeTeamExternalId` | チーム照合に利用 |
| `home_team.name` / `home_team_name` | `homeTeamName` | external_id 未登録時の暫定照合に利用 |
| `away_team.external_id` / `away_team_external_id` | `awayTeamExternalId` | チーム照合に利用 |
| `away_team.name` / `away_team_name` | `awayTeamName` | external_id 未登録時の暫定照合に利用 |
| `stadium.external_id` / `stadium_external_id` | `stadiumExternalId` | 球場照合に利用 |
| `stadium.name` / `stadium_name` | `stadiumName` | external_id 未登録時の暫定照合に利用 |
| `scheduled_at` / `start_time` | `scheduledAt` | `config('app.timezone')` へ正規化 |
| `status` | `status` | `GameStatus` enum へ変換 |
| `home_score` / `score.home` | `homeScore` | nullable |
| `away_score` / `score.away` | `awayScore` | nullable |
| `result_updated_at` / `updated_at` | `resultUpdatedAt` | nullable |

## Status Mapping

| External status | GameStatus |
|---|---|
| `scheduled`, `pre_game`, `upcoming` | `scheduled` |
| `live`, `in_progress` | `live` |
| `finished`, `final`, `completed` | `finished` |
| `postponed` | `postponed` |
| `cancelled`, `canceled` | `cancelled` |

未対応ステータスや必須項目不足はエラーとして数え、該当試合のみスキップします。

## Matching Rules

- Team / Stadium は `external_id` による照合を優先する
- マスタ側の `external_id` が未登録、または一致しない場合は名称照合を暫定利用する
- Team / Stadium を照合できない試合はスキップする
- 同期処理中に Team / Stadium マスタを自動作成しない
- `home_team_id` と `away_team_id` が同一になる試合はスキップする

## Command

```bash
php artisan baseball:import-games --from=2026-03-01 --to=2026-03-31
```

`--from` と `--to` は任意です。指定された値は `BaseballApiInterface::getGames()` の query として渡されます。

外部API未接続の開発・テストでは Fake API を使います。

```env
BASEBALL_API_DRIVER=fake
```

同期結果は `created` / `updated` / `skipped` / `errors` の件数として返され、Command でも表示されます。
