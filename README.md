# Laravel Test Task – Eloquent CRUD

## Описание
Тестовое задание на взаимодействие с Eloquent-моделями.

Реализовано:
- Модели **Author** и **Book**
- Связь: `Author hasMany Book`, `Book belongsTo Author`
- Миграции
- Seeder (10 книг)
- Форма создания книги
- Список книг
- Валидация через FormRequest

Без Docker, без JS-фреймворков, чистый Laravel + PHP.

---

## Требования
- PHP >= 8.1
- Composer
- MySQL

---

## Установка

```bash
git clone <repository-url>
cd eloquent-test
composer install
```

Скопировать `.env`:

```bash
cp .env.example .env
php artisan key:generate
```

Настроить подключение к БД в `.env`:

```env
DB_DATABASE=eloquent_test
DB_USERNAME=root
DB_PASSWORD=
```

---

## Миграции и сидеры

```bash
php artisan migrate --seed
```

---

## Запуск

```bash
php artisan serve
```

Открыть в браузере:

- http://localhost:8000/books

---

## Структура

- `app/Models` — Eloquent модели
- `app/Http/Controllers` — контроллеры
- `app/Http/Requests` — FormRequest валидация
- `database/migrations` — миграции
- `database/seeders` — сидеры
- `resources/views` — Blade шаблоны

---

## Комментарий
Задание выполнено с упором на читаемость, минимализм и соответствие стандартам Laravel.

Проект запускается без дополнительной настройки и готов к проверке.

