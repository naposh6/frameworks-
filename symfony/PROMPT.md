# Промпт для генерації CRUD API — Symfony

## Технологія: Symfony 6.4 + Doctrine ORM

## Запит до AI:

Створи REST API для сутності "Property" (об'єкт нерухомості)
у проєкті Symfony 6.4 з наступними полями:
- id (int, автоінкремент)
- title (string) — назва об'єкта нерухомості
- address (string) — адреса
- price (float) — ціна
- area (float) — площа в м²
- type (string) — тип нерухомості (квартира, будинок, комерційна)
- createdAt (datetime) — дата створення запису

Реалізуй такі endpoints у контролері PropertyController:
- GET /api/properties — отримати список усіх об'єктів нерухомості
- GET /api/properties/{id} — отримати один об'єкт за ID
- POST /api/properties — створити новий об'єкт нерухомості
- PATCH /api/properties/{id} — частково оновити дані об'єкта
- DELETE /api/properties/{id} — видалити об'єкт

Вимоги:
- Використай Doctrine ORM (Entity + Repository)
- Поверни відповіді у форматі JSON
- Для POST/PATCH перевіряй валідність вхідних даних
- Повертай коректні HTTP-статуси (200, 201, 404, 400)
- Згенеруй міграцію бази даних для цієї сутності