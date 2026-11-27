# Workshop 3: Student and Course REST API

**Student:** Prasanna Raj Kunwar  
**Repository:** https://github.com/prasannar2006/6CS056-Workshop  
**Branch:** `workshop-3`

## Aim

Extend the training institute application with REST endpoints for students and courses. The API separates validation from controller actions and returns consistent JSON through Laravel API Resources.

## Work completed

- Registered RESTful Student and Course routes with `Route::apiResource`.
- Added create and update Form Requests for both resources.
- Added `StudentResource` and `CourseResource` to shape API responses.
- Updated API controllers to use validated input and return REST status codes.
- Kept the existing Week 1 and Week 2 browser interface and enrollment API routes.
- Added a Postman collection at `postman/Workshop3-API.postman_collection.json` for Student and Course CRUD requests and invalid-email validation.

Laravel API routing was already configured in `bootstrap/app.php` and `routes/api.php`, so no duplicate API installation was needed.

## Status codes

| Response | Meaning |
| --- | --- |
| `200 OK` | List, show, or update succeeded |
| `201 Created` | A Student or Course was created |
| `204 No Content` | A Student or Course was deleted |
| `404 Not Found` | The requested model does not exist |
| `422 Unprocessable Content` | Submitted data failed validation |

## Verification

The Workshop 3 API feature checks passed: **4 tests, 27 assertions**. They cover Student and Course list/create/show/update/delete flows, invalid Student email validation, and missing model responses.

## Postman screenshot evidence

Import the included collection into Postman, start the Laravel server, and run the collection. Add screenshots showing the request URL, HTTP status, and JSON response for the Student and Course requests before submitting this report. The collection saves the created IDs automatically so the following show, update, and delete requests can use them.

Start the server from the repository folder with:

```bash
php artisan serve
```
