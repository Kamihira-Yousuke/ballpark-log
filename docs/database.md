# Database Design

Ballpark Log の試合予定・試合結果管理で利用する主要データモデルです。

## ER Diagram

```mermaid
erDiagram
    teams ||--o{ games : "home_team"
    teams ||--o{ games : "away_team"
    stadiums ||--o{ games : "hosts"

    teams {
        bigint id PK
        string external_id UK
        string name
        string short_name
        string league
        string logo_url
        timestamp created_at
        timestamp updated_at
    }

    stadiums {
        bigint id PK
        string external_id UK
        string name
        string prefecture
        string city
        decimal latitude
        decimal longitude
        string stadium_type
        timestamp created_at
        timestamp updated_at
    }

    games {
        bigint id PK
        string external_id UK
        bigint home_team_id FK
        bigint away_team_id FK
        bigint stadium_id FK
        datetime scheduled_at
        string status
        unsignedTinyInteger home_score
        unsignedTinyInteger away_score
        datetime result_updated_at
        timestamp created_at
        timestamp updated_at
    }
```

## Tables

### teams

| Column | Type | Constraint | Description |
|---|---|---|---|
| id | bigint | PK | Internal ID |
| external_id | string | UNIQUE, nullable | External API team ID |
| name | string | NOT NULL | Official team name |
| short_name | string | NOT NULL | Short team name |
| league | string | NOT NULL | `central` / `pacific` |
| logo_url | string | nullable | Team logo URL |
| created_at | timestamp | | Created timestamp |
| updated_at | timestamp | | Updated timestamp |

### stadiums

| Column | Type | Constraint | Description |
|---|---|---|---|
| id | bigint | PK | Internal ID |
| external_id | string | UNIQUE, nullable | External API stadium ID |
| name | string | NOT NULL | Stadium name |
| prefecture | string | NOT NULL | Prefecture |
| city | string | nullable | City, ward, town, or village |
| latitude | decimal(10,7) | nullable | Latitude |
| longitude | decimal(10,7) | nullable | Longitude |
| stadium_type | string | NOT NULL | `indoor` / `outdoor` |
| created_at | timestamp | | Created timestamp |
| updated_at | timestamp | | Updated timestamp |

Weather features should use stadiums that have both latitude and longitude. The stadium type does not disable weather support.

### games

| Column | Type | Constraint | Description |
|---|---|---|---|
| id | bigint | PK | Internal ID |
| external_id | string | UNIQUE, nullable | External API game ID |
| home_team_id | bigint | FK, restrict on delete | Home team |
| away_team_id | bigint | FK, restrict on delete | Away team |
| stadium_id | bigint | FK, nullable, null on delete | Stadium |
| scheduled_at | datetime | NOT NULL, indexed | Scheduled first pitch time |
| status | string | NOT NULL, indexed | `scheduled` / `live` / `finished` / `postponed` / `cancelled` |
| home_score | unsignedTinyInteger | nullable | Home team score |
| away_score | unsignedTinyInteger | nullable | Away team score |
| result_updated_at | datetime | nullable | Last result update timestamp |
| created_at | timestamp | | Created timestamp |
| updated_at | timestamp | | Updated timestamp |

`home_team_id` and `away_team_id` must be different. MySQL enforces this with the `games_home_away_team_different` check constraint.
