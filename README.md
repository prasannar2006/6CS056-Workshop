# Northstar Institute — Workshop 1

A Laravel application for maintaining a training institute's student directory and course catalogue. Week 1 keeps these resources independent; course enrollment and the many-to-many relationship are reserved for a later workshop.

## Requirements

- PHP 8.3+
- Composer
- Node.js and npm
- SQLite (the default local setup) or a configured MySQL database

## Run locally

```bash
composer install
test -f .env || cp .env.example .env
php artisan key:generate
touch database/database.sqlite
```

Set `DB_CONNECTION=sqlite` in `.env` for the default SQLite setup. To use MySQL, configure the `DB_*` values for your local server instead.

```bash
php artisan migrate
npm install
npm run dev
```

In another terminal, run `php artisan serve`, then open [http://127.0.0.1:8000](http://127.0.0.1:8000). Register or sign in to open the student directory.

## Features

- Student create, list, detail, edit, and delete operations
- Course create, list, detail, edit, and delete operations
- Many-to-many student/course enrollment, manageable from either record's detail page
- Server-side validation, unique student email, CSRF tokens, and confirmation before deletion
- Search and pagination for students, plus search, pagination, and course filters for difficulty and availability
- Page navigation, search, filters, and CRUD form submissions update the interface without a full page reload
- Responsive Blade interface with field-level validation feedback
- Login-protected student, course, enrollment, and device-tool pages
- Optional browser location, camera preview, and device orientation tools
- Bearer-token-protected JSON REST API for students, courses, and enrollments

## Main routes

- `/students` — student directory; `/students/create` — add a student
- `/courses` — course catalogue; `/courses/create` — add a course
- `/devices` — user-triggered location, camera, and orientation demos
- Standard Laravel resource routes provide each record's detail, edit, update, and delete actions.

The database migrations are in `database/migrations`. Student fields are name, email, phone, address, and date of birth. Course fields are name, description, duration in weeks, fee, difficulty, and active status.

## REST API

Set a private token in `.env` before using the API. Generate one with:

```bash
php -r 'echo bin2hex(random_bytes(32)), PHP_EOL;'
```

Copy the generated value to `TRAINING_API_TOKEN` in `.env`, then refresh cached configuration if needed with `php artisan config:clear`. Send it as `Authorization: Bearer <token>`. All API routes require the token; if it is unset, the API returns `503` rather than exposing student records.

| Method | Endpoint | Description |
| --- | --- | --- |
| GET, POST | `/api/students` | List students (supports `search`, `per_page`) or create one |
| GET, PUT, PATCH, DELETE | `/api/students/{id}` | Read, update, or delete a student |
| GET, POST | `/api/courses` | List courses (supports `search`, `difficulty`, `is_active`, `per_page`) or create one |
| GET, PUT, PATCH, DELETE | `/api/courses/{id}` | Read, update, or delete a course |
| GET | `/api/students/{student}/courses` | List a student's courses |
| POST, DELETE | `/api/students/{student}/courses/{course}` | Enroll or unenroll a student |

For example, list courses with `curl -H "Authorization: Bearer $TRAINING_API_TOKEN" http://127.0.0.1:8000/api/courses`.
