#!/bin/bash

# Перевірка та запуск Redis у Docker
echo "🔄 Starting Redis..."
docker start redis-server || echo "⚠️ Redis container not found or Docker not running. Skipping..."

# Запуск усіх сервісів однією командою
echo "🚀 Launching all services (Serve, Reverb, Queue, Vite)..."
npm run start
