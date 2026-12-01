# Viva Guide for Workshops 1 to 4

## A short project explanation

This is a Laravel training institute application. It manages students and courses. It uses MVC for the web pages, Eloquent models for database records, Blade for the interface, and separate API endpoints for the mobile-client workshop. Week 4 adds account login, roles, course ownership, and a Gate so a regular user can manage only their own courses while an administrator can manage all courses.

## What each workshop added

### Workshop 1

- Built Student and Course create, list, detail, edit, and delete features.
- Added validation, search, pagination, and the Student-Course many-to-many relationship.
- Added device examples and an earlier token-protected API implementation.

### Workshop 2

- Refactored the web CRUD pages into resource routes and controller actions.
- Used named routes and route model binding.
- Reused Blade layouts, form partials, alerts, and form-field components.
- Added the Student date cast and derived age accessor.

### Workshop 3

- Built Student and Course REST controllers.
- Moved API input validation into Form Request classes.
- Used API Resource classes to shape JSON and returned HTTP status codes such as 201, 204, and 422.

Workshop 3 is on its own branch. The Week 4 brief says to start from Workshop 2, so `Workshop4` is branched from `workshop-2`.

### Workshop 4

- Added registration, login, and POST logout through `AuthController`.
- New accounts get the normal `user` role and hashed passwords.
- Added the `role` field, seeded an administrator, and linked courses to their owner.
- Students remain shared by all signed-in staff.
- Defined the `manage-course` Gate once and checked it for viewing, editing, updating, deleting, and enrollment changes.
- Normal users see and manage their own courses. Admin users can manage every course.

## Where to look during a viva

| If asked about | Open this file |
| --- | --- |
| Website URLs and middleware | `routes/web.php` |
| JSON API endpoints (Workshop 3 branch) | `routes/api.php` |
| Login, registration, logout logic | `app/Http/Controllers/AuthController.php` |
| Student CRUD behavior | `app/Http/Controllers/StudentController.php` |
| Course CRUD and ownership checks | `app/Http/Controllers/CourseController.php` |
| Enrollment authorization | `app/Http/Controllers/EnrollmentController.php` |
| Student, Course, and User relationships | `app/Models/Student.php`, `Course.php`, `User.php` |
| Central course authorization rule | `app/Providers/AppServiceProvider.php` |
| Database schema changes | `database/migrations/` |
| Seeded administrator | `database/seeders/AdminSeeder.php` |
| Main navigation links and logout button | `resources/views/partials/navbar.blade.php` |
| Student list buttons | `resources/views/students/index.blade.php` |
| Course list buttons | `resources/views/courses/index.blade.php` |
| Shared delete button form | `resources/views/components/delete-form.blade.php` |
| Shared page layout and common CSS | `resources/views/layouts/app.blade.php`, `public/css/app.css` |
| Login and registration UI | `resources/views/auth/login.blade.php`, `register.blade.php` |

## Config and routes in this project

**Routes** map a URL and HTTP method to a page or controller action. `routes/web.php` holds the session-based website routes. `Route::resource('students', StudentController::class)` expands into the standard CRUD routes. The `auth` middleware group protects student and course operations. Guest middleware protects the login and registration pages. Workshop 3 adds JSON routes through `routes/api.php`.

**Configuration** holds application-wide settings. `config/database.php` selects SQLite or another database, `config/auth.php` defines guards and user providers, `config/session.php` controls session storage, and `config/fortify.php` configures Fortify's extra verification, reset-password, and two-factor features. Most settings can read values from `.env`; do not commit `.env` because it may contain local secrets.

`bootstrap/app.php` tells Laravel which route files to load and configures middleware and JSON error handling. It is the application bootstrap, not the place where individual CRUD URLs are normally declared.

## How to change or remove a button

First identify whether the button appears in one page or several pages.

1. For the Student table's View, Edit, or Delete buttons, open `resources/views/students/index.blade.php` and find the row actions.
2. For the Course table's actions, open `resources/views/courses/index.blade.php`.
3. For the navigation menu or logout button, open `resources/views/partials/navbar.blade.php`.
4. For the shared delete form used on several pages, open `resources/views/components/delete-form.blade.php`.
5. Remove only the relevant `<a>` or `<x-delete-form>` call, save, and reload the page.

Removing a button only changes the interface. To prevent a user from performing the action by entering a URL directly, protect the controller action or route. Workshop 4 does this for courses with `Gate::authorize('manage-course', $course)`.

## Common viva questions

**What is MVC?**  
Model represents data and relationships, View displays the page, and Controller handles a request and chooses the response.

**What is the difference between authentication and authorization?**  
Authentication checks who has logged in. Authorization checks what that signed-in user is allowed to do.

**What does `Route::resource` do?**  
It registers the conventional list, create, store, show, edit, update, and delete routes for a controller.

**What is route model binding?**  
Laravel reads a route parameter such as `{course}`, finds the matching Course model, and passes it to the controller. If it cannot find the record, the request receives a 404 response.

**Why use a Gate?**  
The `manage-course` Gate keeps the course access rule in one place. Controllers can reuse it before showing or changing a course.

**How are courses and users related?**  
One User has many Courses. Each Course belongs to one User through `courses.user_id`.

**Why is `user_id` not accepted from the course form?**  
The server gets the owner from the signed-in account. A browser-submitted ID could be changed, so trusting it could assign a course to someone else.

**How can you show that students are shared?**  
Student routes require login but do not filter the Student query by owner. Any signed-in user can work with shared Student records.

**How do you confirm the registered routes?**  
Run `php artisan route:list`. Add `--path=students`, `--path=courses`, or `--path=api` to narrow the list.

## Run and inspect the application

```bash
cd ~/6CS056/my-project
git switch Workshop4
php artisan route:list
php artisan serve
```

Open `http://127.0.0.1:8000/register` to create a regular user. After signup or login, the app opens the Students page. To seed the administrator on a migrated local database, run `php artisan db:seed`; the example credentials are in `AdminSeeder.php`.

Before demonstrating a destructive test, use a disposable local database. Do not clear your existing courses just to test this workshop.
