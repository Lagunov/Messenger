# 💬 Messenger в реальному часі

Високопродуктивний чат на **Laravel 11** та **Reverb**.

## 🛠 Стек
- **Framework:** Laravel 11 (PHP 8.3+)
- **Real-time:** Laravel Reverb (WebSockets)
- **Broadcasting:** Redis
- **Database:** MySQL 8+
- **Frontend:** Alpine.js + Tailwind + Echo

## 🚀 Швидкий старт
```bash
docker compose up -d --build
docker exec -it chat-task-server php artisan migrate --seed
docker exec -d chat-task-server php artisan reverb:start
docker exec -d chat-task-server php artisan queue:work
```
URL: **[http://localhost:8000](http://localhost:8000)**

## 🧪 Дані для входу
- `test1@example.com` / `password`
- `test2@example.com` / `password`
