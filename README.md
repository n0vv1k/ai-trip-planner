# 🧭 AI Trip Planner

AI Trip Planner — это fullstack pet-проект, который генерирует маршруты по городу на основе пользовательского запроса с использованием AI.

Проект демонстрирует навыки работы с Laravel (backend), React (frontend) и интеграцией карт.

---

## 🚀 Возможности

-   🤖 Генерация маршрутов по текстовому запросу
-   🗺️ Отображение маршрута на карте (Leaflet)
-   📍 Кастомные маркеры с порядком точек
-   🧭 Автоматическое масштабирование карты под маршрут
-   🖼️ Отображение фото мест
-   📚 История маршрутов
-   ❌ Удаление маршрутов
-   🔗 Открытие маршрута в Google Maps
-   📌 Открытие отдельных точек в Google Maps

---

## 🛠️ Технологии

### Backend

-   PHP 8+
-   Laravel
-   MySQL
-   Eloquent ORM
-   API Resources
-   Form Requests

### Frontend

-   React
-   Vite
-   JavaScript (ES6+)
-   CSS

### Карты

-   Leaflet
-   OpenStreetMap

---

## 📂 Архитектура проекта

-   `app/Models` — модели (Place, TripRoute, RoutePoint)
-   `app/Services` — бизнес-логика (AiRouteService)
-   `app/Http/Controllers/Api` — API контроллеры
-   `app/Http/Resources` — API трансформация данных
-   `resources/js` — React frontend
-   `resources/css` — стили

---

## ⚙️ Установка

### 1. Клонировать репозиторий

```bash
git clone https://github.com/your-username/ai-trip-planner.git
cd ai-trip-planner
```

---

### 2. Установить зависимости

```bash
composer install
npm install
```

---

### 3. Настроить .env

```bash
cp .env.example .env
php artisan key:generate
```

Настрой базу данных в `.env`:

```env
DB_DATABASE=ai_trip_planner
DB_USERNAME=root
DB_PASSWORD=
```

---

### 4. Запустить миграции и сидеры

```bash
php artisan migrate
php artisan db:seed
```

---

### 5. Запустить проект

```bash
php artisan serve
npm run dev
```

---

## 🌐 Использование

1. Открой:

```
http://127.0.0.1:8000
```

2. Введи запрос, например:

```
Хочу маршрут по Варшаве на 1 день с кофе и музеями
```

3. Получи:

-   маршрут
-   карту
-   список точек
-   фото мест

---

## 🧠 Как работает генерация маршрута

1. Пользователь вводит текстовый запрос
2. Backend обрабатывает его через `AiRouteService`
3. Выбираются подходящие места из базы
4. Формируется маршрут
5. Данные сохраняются в БД
6. Frontend отображает результат

---

## 📌 API

### Генерация маршрута

```
POST /api/routes/generate
```

```json
{
    "prompt": "Хочу маршрут по Варшаве на 1 день"
}
```

---

### Получение истории

```
GET /api/routes
```

---

### Удаление маршрута

```
DELETE /api/routes/{id}
```

---

## 📸 Скриншоты

### Главный экран

![Главный экран](public/screenshots/main.png)

### Карта маршрута

![Карта](public/screenshots/map.png)

---

## 🔥 Что можно улучшить

-   Авторизация пользователей
-   Сохранение маршрутов по аккаунтам
-   Фильтры (город, категории, длительность)
-   Интеграция с реальным AI API (OpenAI)
-   Избранные маршруты
-   Drag & drop для изменения порядка точек

---

## 👨‍💻 Автор

**Новиков Александр**

---

## ⭐️ Итог

Проект демонстрирует:

-   fullstack разработку
-   работу с API
-   интеграцию карт
-   архитектуру Laravel + React
