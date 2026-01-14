# Comments API (Laravel 11)

Тестовое задание: реализация API для системы комментариев к контенту  
(Новости и Видео посты) с поддержкой вложенных комментариев и курсорной пагинации.

Проект реализован на **Laravel 11**, без UI, только API.

---

## Функциональность

- CRUD для:
  - Новостей
  - Видео постов
  - Комментариев
- Комментарии:
  - Полиморфные (`News`, `VideoPost`, `Comment`)
  - Поддержка неограниченной вложенности
- Ответы на комментарии реализованы как отдельные комментарии
- Курсорная пагинация комментариев
- Чистая архитектура:
  - Form Request для валидации
  - API Resource для формирования ответов
- Unit-тесты бизнес-логики

---

## Технологии

- PHP **8.2+**
- Laravel **11**
- MySQL **8+**
- PHPUnit
- SQLite (in-memory) для тестов

---

## Установка

```bash
git clone https://github.com/your-username/comments-api.git
cd comments-api

composer install
cp .env.example .env
php artisan key:generate
```

## Настрой .env

```bash
DB_CONNECTION=mysql
DB_DATABASE=comments_api
DB_USERNAME=root
DB_PASSWORD=
```

## Создать базу данных и выполнть миграцию

```bash
php artisan migrate
```

## Запуск

```bash
php artisan serve
```

## API эндпоинты

Новости
Метод	URI	                Описание
POST	/api/news	        Создание новости
GET	    /api/news/{id}	    Получение новости с комментариями

Видео посты
Метод	URI	                Описание
POST	/api/videos	        Создание видео поста
GET	    /api/videos/{id}	Получение видео поста с комментариями

Комментарии
Метод	URI	Описание
POST	/api/comments	    Создание комментария
GET	    /api/comments/{id}	Получение комментария
PUT	    /api/comments/{id}	Обновление комментария
DELETE	/api/comments/{id}	Удаление комментария
