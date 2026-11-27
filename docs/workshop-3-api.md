# Workshop 3 API Guide and Report Notes

## Purpose

Workshop 3 adapts the student and course backend so a mobile client can use it through a REST API. The existing Week 1 and Week 2 browser pages remain available at `/students` and `/courses`.

## Run the application

From the project folder:

```bash
php artisan serve
```

The API base URL is `http://127.0.0.1:8000/api`. The API routes are listed with:

```bash
php artisan route:list --path=api
```

## API endpoints

| Method | URL | Success response |
| --- | --- | --- |
| GET | `/api/students` | `200 OK`, paginated student resources |
| POST | `/api/students` | `201 Created`, created student resource |
| GET | `/api/students/{id}` | `200 OK`, one student resource |
| PUT or PATCH | `/api/students/{id}` | `200 OK`, updated student resource |
| DELETE | `/api/students/{id}` | `204 No Content` |
| GET | `/api/courses` | `200 OK`, paginated course resources |
| POST | `/api/courses` | `201 Created`, created course resource |
| GET | `/api/courses/{id}` | `200 OK`, one course resource |
| PUT or PATCH | `/api/courses/{id}` | `200 OK`, updated course resource |
| DELETE | `/api/courses/{id}` | `204 No Content` |

Invalid input returns `422 Unprocessable Content` with JSON validation errors. A missing model returns `404 Not Found`.

## Example request bodies

Create a student:

```json
{
  "name": "Asha Example",
  "email": "asha@example.test",
  "phone": "9800000000",
  "address": "Kathmandu",
  "date_of_birth": "2002-03-15"
}
```

Create a course:

```json
{
  "name": "Laravel Basics",
  "description": "Introduction to Laravel MVC",
  "duration": 6,
  "fee": 12000,
  "difficulty": "Easy",
  "is_active": true
}
```

## Implementation map

- `routes/api.php` registers REST routes with `Route::apiResource`.
- `app/Http/Requests/Student/` and `app/Http/Requests/Course/` hold create and update validation rules.
- `app/Http/Controllers/Api/` handles API list, create, read, update, and delete actions.
- `app/Http/Resources/` maps Student and Course models to consistent JSON fields.
- The existing Eloquent models keep database access and student/course relationships.

## Postman walkthrough

Import `postman/Workshop3-API.postman_collection.json` into Postman. It has a `baseUrl` collection variable set to `http://127.0.0.1:8000`, and saves each created record ID for the following show, update, and delete requests. Run the collection requests in order and capture screenshots showing the method, URL, status, and response body for both Student and Course endpoints.

1. `GET {{baseUrl}}/api/students`
2. `POST {{baseUrl}}/api/students` with the student JSON above.
3. `GET {{baseUrl}}/api/students/{id}` using the returned ID.
4. `PATCH {{baseUrl}}/api/students/{id}` with `{"phone":"9811111111"}`.
5. `DELETE {{baseUrl}}/api/students/{id}`.
6. Repeat the same five actions for `/api/courses` using the course JSON above.
7. Optional validation check: send a Student POST with an invalid email and capture the `422` response.

## Submission report details

Repository: [https://github.com/prasannar2006/6CS056-Workshop](https://github.com/prasannar2006/6CS056-Workshop)

Branch: `workshop-3`

The report draft is [`workshop-3-report.md`](workshop-3-report.md). Add the Postman screenshots from the walkthrough above before submitting it. Screenshots must come from your own run so they show the actual response and status from your local database.
