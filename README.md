# Ballpark Log

Laravel と Vue.js で作る、プロ野球の試合予定・観戦予定・観戦記録管理アプリケーションです。

## Tech Stack

- Backend: PHP 8.3 / Laravel 13 / Laravel Sanctum
- Frontend: Vue 3 / TypeScript / Vite / Pinia / Vue Router / Axios
- Database: MySQL 8.4
- Runtime: Docker Compose / Nginx / PHP-FPM / Node 22
- CI: GitHub Actions

## Setup

```bash
cp backend/.env.example backend/.env
docker compose up --build -d
docker compose exec backend php artisan key:generate
```

ホストの `3306` が利用中の場合は、`MYSQL_PORT=3307 docker compose up --build -d` のように MySQL の公開ポートを変更できます。

別ターミナルで初回マイグレーションを実行します。

```bash
docker compose exec backend php artisan migrate
```

初期マスタデータも投入する場合は Seeder を実行します。

```bash
docker compose exec backend php artisan db:seed
```

外部野球APIから試合予定を同期する場合は、日付範囲を指定して Import Command を実行します。

```bash
docker compose exec backend php artisan baseball:import-games --from=2026-03-01 --to=2026-03-31
```

## URLs

- Frontend: http://localhost:5173
- Backend API: http://localhost:8080/api/v1/health
- Nginx: http://localhost:8080
- MySQL: localhost:3306

## Local Checks

```bash
cd backend
php artisan test
```

```bash
cd frontend
npm run build
```

frontend をホストで実行する場合は Node.js 20.19 以上、または Node.js 22.12 以上を利用します。

## Roadmap

- [x] Laravel・Vue・MySQL の開発環境構築
- [x] Health API と Vue からの疎通確認
- [x] チーム・球場・試合のデータモデル整備
- [x] 実在するNPBチーム・球場データの投入
- [x] 外部API試合予定のDTO変換・DB同期基盤
- [ ] 試合予定APIと一覧画面の実装
- [ ] 観戦予定・観戦記録の管理
- [ ] 天気API連携

## Documents

- [Database Design](docs/database.md)
- [NPB Master Data](docs/npb-master-data.md)
- [Baseball API Client](docs/baseball-api.md)
- [Game Schedule Import](docs/game-schedule-import.md)

## External Baseball API

外部野球APIへのアクセスは `BaseballApiInterface` 経由で行います。APIキーやBase URLは `backend/.env` の `BASEBALL_API_*` に設定し、テストや外部API未接続の開発では `BASEBALL_API_DRIVER=fake` を利用できます。

## Issue #1

初期対応として、Laravel・Vue・MySQL の開発環境、Health API、Vue からの API 疎通、GitHub Actions を整備しました。詳細は [docs/issue-1.md](docs/issue-1.md) を参照してください。
