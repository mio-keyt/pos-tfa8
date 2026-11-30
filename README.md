# Laravel POS account management

A Laravel 12 application for managing customer and user account records. Laravel Breeze provides registration, login, logout, and profile management. Customer and user CRUD use resource controllers, and every management route requires authentication.

## Requirements

- PHP 8.2 or newer with Laravel's required extensions and `pdo_mysql`.
- Composer 2.
- Node.js 22.12 or newer and npm.
- MySQL or MariaDB, such as the database service included with XAMPP.
- `pdo_sqlite` for the in-memory automated test database.

## Set up a copy of this repository

1. Clone or download the repository, then open its project folder in your terminal.
2. Install the dependencies:

   ```bash
   composer install
   npm ci
   ```

3. Copy `.env.example` to `.env`. In PowerShell, use `Copy-Item .env.example .env`; in Command Prompt, use `copy .env.example .env`.
4. Start MySQL. Create an empty database named `pos_tfa8`, then set your database credentials in `.env`:

   ```dotenv
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=pos_tfa8
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. Generate the application key and create the tables:

   ```bash
   php artisan key:generate
   php artisan migrate --seed
   npm run build
   php artisan test
   php artisan serve
   ```

6. Open `http://127.0.0.1:8000/register` and create your own account. There is no shared default password. The seeder supplies only two fictional customer records.

The repository should include `composer.lock` and `package-lock.json`, which are generated during initial setup. If you are assembling the project for the first time rather than cloning the completed repository, use `npm install` to generate the npm lockfile.

## Features

- Customers: list, create, view, edit, and delete records containing a name, unique email address, optional phone number, and optional address.
- Users: list, create, view, edit, and delete accounts containing a name, unique email address, and hashed password.
- Dashboard: customer and user totals, recent customers, and navigation to management pages.
- Authentication: Breeze registration, login, logout, password confirmation, password reset scaffolding, and profile management.
- Validation: required fields, email formats, unique email addresses, maximum lengths, and password confirmation.
- Pagination for customer and user lists.

Every registered, authenticated account can manage both resources, as required by this activity. An empty password on the edit-user form preserves the existing password. Deleting the account currently in use logs that user out and invalidates the session.

The local environment uses `MAIL_MAILER=log`. Password reset messages are written to `storage/logs/laravel.log`. Configure an SMTP mailer if you need real email delivery.

## Resource route structure

Both resources are registered inside the same authentication group in `routes/web.php`:

```php
Route::middleware('auth')->group(function () {
    Route::resource('customers', CustomerController::class);
    Route::resource('users', UserController::class);
});
```

For `customers`, Laravel maps the routes as follows. The same pattern applies to `users`.

| HTTP method | URL | Controller method | Route name |
| --- | --- | --- | --- |
| GET | `/customers` | `index` | `customers.index` |
| GET | `/customers/create` | `create` | `customers.create` |
| POST | `/customers` | `store` | `customers.store` |
| GET | `/customers/{customer}` | `show` | `customers.show` |
| GET | `/customers/{customer}/edit` | `edit` | `customers.edit` |
| PUT or PATCH | `/customers/{customer}` | `update` | `customers.update` |
| DELETE | `/customers/{customer}` | `destroy` | `customers.destroy` |

Each controller method handles one action. `index`, `create`, `show`, and `edit` return views. `store`, `update`, and `destroy` write changes and redirect to the resource list. Model binding supplies the requested customer or user.

The forms include `@csrf`. Update forms include `@method('PUT')`; delete forms include `@method('DELETE')`. Passwords are hashed with `Hash::make`, and password fields are never populated with an existing password or hash. Breeze's authentication and session controllers are retained.

To understand the refactor, a manually defined pair such as:

```php
Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');
// Additional individual CRUD routes would normally follow.
```

is covered by the single `Route::resource('customers', CustomerController::class)` registration. This project begins with the final resource route implementation.

## Verify access control

Run:

```bash
php artisan route:list --path=customers -v
php artisan route:list --path=users -v
php artisan test
```

The route listings should show the seven conventional actions for each resource, with `PUT|PATCH` sharing the update route. The management routes should include `auth` middleware.

For a browser check:

1. Log out, then directly visit `/customers` and `/users`. Each should redirect to `/login`.
2. Log in, revisit both URLs, and confirm the lists load.
3. Create, view, edit, and delete a temporary customer.
4. Create a temporary second user, edit that user's name, and confirm leaving its password blank preserves login with its original password.
5. Log in as the temporary user to confirm the account can authenticate, then log out and sign back in with your main account.
6. Delete the temporary user and log out. Confirm management pages require login again.

The PHPUnit configuration forces tests to use an in-memory SQLite database. The account management tests cover guest access to read and write actions, authenticated pages and CRUD, duplicate customer email validation, password confirmation, password hashing, blank password updates, self deletion, and loss of access after logout. Breeze's generated authentication tests also remain in the project.

## Submit and deploy

See [docs/SUBMISSION_CHECKLIST.md](docs/SUBMISSION_CHECKLIST.md) for the GitHub and hosted URL requirements. See [docs/HOSTING.md](docs/HOSTING.md) for hosting steps.

Commit the generated application folder containing `artisan` and `composer.json`. Commit your migrations, seeders, source files, and dependency lockfiles. Keep `.env`, `vendor`, and `node_modules` out of the repository using the generated Laravel `.gitignore`.

## References

- [Laravel resource controllers](https://laravel.com/docs/12.x/controllers#resource-controllers)
- [Laravel route group middleware](https://laravel.com/docs/12.x/routing#route-group-middleware)
- [Laravel Breeze source](https://github.com/laravel/breeze)
- [Laravel Breeze installation instructions](https://laravel.com/docs/11.x/starter-kits#laravel-breeze)
- [Laravel deployment](https://laravel.com/docs/12.x/deployment)
