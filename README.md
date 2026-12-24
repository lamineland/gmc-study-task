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

## Tests

```bash
php artisan test
vendor/bin/pint --test
vendor/bin/phpstan analyse
```
