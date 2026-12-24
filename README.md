# StudyTasks

A small task tracker. A tiny API that tracks study tasks.

![CI](https://github.com/lamineland/gmc-study-task/actions/workflows/ci.yml/badge.svg)

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
npm install
```

## Run

```bash
php artisan serve
```

The API is available at `http://localhost:8000/api/tasks`.

## Endpoints

- `GET /api/tasks` list tasks, newest first
- `GET /api/tasks?pending=1` list unfinished tasks
- `POST /api/tasks` create a task
- `GET /api/tasks/{id}` show one task
- `PUT /api/tasks/{id}` and `PATCH /api/tasks/{id}` update a task
- `PATCH /api/tasks/{id}/done` mark a task done
- `DELETE /api/tasks/{id}` delete a task
- `GET /api/progress` percent of tasks marked done

## Tests

```bash
php artisan test
vendor/bin/pint --test
vendor/bin/phpstan analyse
```
