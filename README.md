# Ученически регистър (Student Registry REST API)

REST API за управление на ученици, изградено с **Laravel 12** и **MySQL**.

## Архитектура

Проектът следва MVC архитектура с разделяне на отговорностите чрез Repository и Service слоеве:

- **Модел (Model):** `app/Models/Student.php`
- **Контролер (Controller):** `app/Http/Controllers/Api/StudentController.php`
- **Бизнес логика (Service):** `app/Services/StudentService.php`
- **Достъп до данни (Repository):** `app/Repositories/StudentRepository.php`
- **Маршрути (Routes):** `routes/api.php`
- **Миграция на таблицата:** `database/migrations/*_create_students_table.php`

## Изисквания

- PHP 8.2+ (с активирано разширение `zip`)
- Composer
- MySQL Server (напр. MySQL 9.4)

## Инсталация и настройка

1. **Създаване на база данни**
   Създайте празна база данни в MySQL с име `school_registry`.

2. **Настройка на връзката (`.env`)**
   Копирайте `.env.example` като `.env` (ако не съществува) и задайте настройките за базата данни:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=school_registry
   DB_USERNAME=root
   DB_PASSWORD=вашата_парола
   ```

3. **Инсталиране на зависимости и миграции**
   ```bash
   composer install
   php artisan key:generate
   php artisan migrate
   ```

4. **Стартиране на сървъра**
   ```bash
   php artisan serve
   ```
   API-то ще бъде достъпно на `http://127.0.0.1:8000/api`.

## Изпълнение на заявки

| Метод | Адрес | Описание | Статус кодове |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/students` | Списък с всички ученици | `200` |
| `GET` | `/api/students/{id}` | Данни за един ученик | `200`, `404` |
| `POST` | `/api/students` | Създаване на нов ученик | `201`, `400`, `409` |
| `PUT` / `PATCH` | `/api/students/{id}` | Редакция на ученик | `200`, `400`, `404`, `409` |
| `DELETE` | `/api/students/{id}` | Изтриване на ученик | `204`, `404` |

Импортирайте приложената Postman колекция (`school_registry_postman_collection.json`), за да тествате всички CRUD операции и случаи на грешка.