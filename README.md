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
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
```

Set `DB_CONNECTION=sqlite` in `.env` for the default SQLite setup. To use MySQL, configure the `DB_*` values for your local server instead.

```bash
php artisan migrate
npm install
npm run dev
```

In another terminal, run `php artisan serve`, then open [http://127.0.0.1:8000](http://127.0.0.1:8000). The home page opens the student directory.

## Features

- Student create, list, detail, edit, and delete operations
- Course create, list, detail, edit, and delete operations
- Server-side validation, unique student email, CSRF tokens, and confirmation before deletion
- Search, pagination, and course filters for difficulty and availability
- Responsive Blade interface with field-level validation feedback

## Main routes

- `/students` — student directory; `/students/create` — add a student
- `/courses` — course catalogue; `/courses/create` — add a course
- Standard Laravel resource routes provide each record's detail, edit, update, and delete actions.

The database migrations are in `database/migrations`. Student fields are name, email, phone, address, and date of birth. Course fields are name, description, duration in weeks, fee, difficulty, and active status.
