# RUPP Library — Library Management (Part 2)

S2-Homework2 for Web & Cloud Technology, Faculty of Engineering, RUPP.
Built with **Laravel 12**, **PostgreSQL 18** and **Bootstrap 5**.

## What is in this part

- Migrations for the `books`, `members` and `borrowings` tables (from the HW1 ER diagram)
- Books pages: list with search, category filter, copies badge and pagination; create / edit with
  validation errors under each field; details page with borrowing history; delete pop-up
- Members pages: list with search by name or member code; create form with automatic member code
- Seeders with 30 books, 20 members and 14 borrowings

## Database

| Table      | Primary key    | Columns |
|------------|----------------|---------|
| books      | book_id        | isbn (unique), title, author, category, published_year, copies_available, shelf |
| members    | member_id      | member_code (unique), name, email (unique), phone, joined_date |
| borrowings | borrowing_id   | book_id (FK → books), member_id (FK → members), borrow_date, due_date, return_date |

Books and members have a many-to-many relationship through `borrowings`.
Deleting a book or a member also deletes its borrowings (`ON DELETE CASCADE`).

## Run it

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Set the database in `.env`:

```
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=library_management
DB_USERNAME=postgres
DB_PASSWORD=your_password
```

Then create the tables, add the sample data and start the server:

```bash
php artisan migrate --seed
php artisan serve
```

Open http://127.0.0.1:8000/books.

## Main files

- `database/migrations/2026_12_03_00000{1,2,3}_create_*_table.php`
- `app/Models/Book.php`, `Member.php`, `Borrowing.php`
- `app/Http/Controllers/BookController.php`, `MemberController.php`
- `resources/views/layouts/app.blade.php`, `books/*`, `members/*`
- `routes/web.php`
