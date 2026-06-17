# Промпт для генерації CRUD API — Laravel

## Технологія: Laravel (13.x docs)

## Запит до AI:

Створи REST API для моделі "Property" (об'єкт нерухомості)
у проєкті Laravel з наступними полями:
- id (автоінкремент)
- title (string) — назва об'єкта нерухомості
- address (string) — адреса
- price (decimal) — ціна
- area (decimal) — площа в м²
- type (string) — тип нерухомості (квартира, будинок, комерційна)
- created_at, updated_at (timestamps)

Реалізуй такі endpoints через PropertyController (resource controller):
- GET /api/properties — список усіх об'єктів
- GET /api/properties/{id} — один об'єкт за ID
- POST /api/properties — створення нового об'єкта
- PATCH /api/properties/{id} — оновлення об'єкта
- DELETE /api/properties/{id} — видалення об'єкта

Вимоги:
- Створи migration для таблиці properties
- Створи Eloquent модель Property
- Додай Form Request для валідації (StorePropertyRequest, UpdatePropertyRequest)
- Поверни JSON-відповіді з відповідними HTTP-статусами
- Зареєструй маршрути у routes/api.php
