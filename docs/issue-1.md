# Issue #1 Laravel・Vue・MySQL開発環境構築

## 対応範囲

- Laravel API アプリケーションを `backend/` に作成
- Vue 3 + TypeScript + Vite アプリケーションを `frontend/` に作成
- Docker Compose で Nginx / PHP-FPM / MySQL / Vite を起動
- `/api/v1/health` で API と DB 接続状態を確認
- Vue から Health API を呼び出して疎通状態を表示
- GitHub Actions で backend test / frontend build を実行

## 動作確認ポイント

- `http://localhost:8080/api/v1/health` が `status: ok` を返す
- `http://localhost:5173` で API 疎通状態が表示される
- backend の Feature test が成功する
- frontend の TypeScript build が成功する
