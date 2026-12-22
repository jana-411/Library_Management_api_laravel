# Library Admin Dashboard (Laravel 13, Blade, Tailwind)

Back up or commit your project before copying anything.

## 1. Copy the new files
Copy these into the same paths in your project. They are all new and replace no API file.

- `resources/views/admin/` (whole folder)
- `app/Http/Controllers/AdminController.php`
- `app/Http/Controllers/AdminAuthController.php`
- `app/Http/Middleware/CheckAdmin.php`

## 2. Manual changes to existing files

### routes/web.php (merge, do not overwrite)
From the supplied `routes/web.php`, copy the two controller `use` lines and the
`Route::prefix('admin')` group into your file. Keep your existing routes, and do not
repeat the `use Illuminate\Support\Facades\Route;` line. Leave `routes/api.php` alone.

### bootstrap/app.php
Add the `admin` alias. `alias()` REPLACES the list each time it is called, so if you
already have an `alias([...])` call (probably for CheckUserRole), add the line inside it.
Keep the key you already use for CheckUserRole.

```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        // ...your existing aliases stay here...
        'admin' => \App\Http\Middleware\CheckAdmin::class,
    ]);
})
```

Also check that `->withRouting(...)` contains `web: __DIR__.'/../routes/web.php',`.

### app/Http/Requests/AddBookRequest.php
`paragraph` is not a Laravel rule, so any non-empty description causes a server error.
Change that one line (this also fixes the same error in your API):

```php
'description' => 'nullable|string|max:255',
```

If this class overrides `failedValidation()` to return JSON, the web form will show JSON
too. Limit that override to `$this->expectsJson()` requests.

## 3. Tailwind
No config change is expected. The layout loads `@vite('resources/css/app.css')`.

- Tailwind v4 (Laravel default): `app.css` contains `@import 'tailwindcss';`.
- Tailwind v3: `content` in `tailwind.config.js` must include `./resources/**/*.blade.php`.

Build the CSS with `npm run build`. Use the build rather than `npm run dev` if you want
no JavaScript at all: the Vite dev server adds its own reload script.

## 4. Run and open
```
php artisan optimize:clear
php artisan route:list --path=admin
npm run build
php artisan serve
```
Open http://127.0.0.1:8000/admin/login

Web login needs sessions. With `SESSION_DRIVER=database` you need a `sessions` table.
If it is missing: `php artisan make:session-table` then `php artisan migrate`.

## 5. Test the administrator login
Use an existing account whose `role` is exactly `admin`. To promote one of your accounts,
run `php artisan tinker`:

```php
$u = App\Models\User::where('phone', 'YOUR_PHONE')->firstOrFail();
$u->role = 'admin';
$u->save();
```

Then check: admin can log in; a normal user is refused; `/admin` while logged out goes to
login; add a book with categories; save payment alone; move a borrow to `sending` and
confirm the quantity drops once; log out; confirm the Flutter app still logs in.

## 6. Assumptions to check
- `users.name` and `categories.name` exist. Without them you will see a dash or "Category #id".
- `borrow_orders` has `address`, `status` and `pay`, and your models allow mass assignment
  of `status` and `pay` (your API already relies on this).
- "Pending" on the dashboard means `status = preparing`.

## 7. Behaviour added beyond the API
- Status moves only `preparing` -> `sending` -> `recieved`, so stock cannot be taken twice
  or skipped. Edit `NEXT_STATUSES` in `AdminController` to change this.
- Sending is refused if a book does not have enough copies; nothing is saved.
- Login is limited to 5 attempts per minute.

## 8. Known issues in the existing API (left unchanged)
`updatePayAndStatusByAdmin` fails when only `pay` is sent, and takes stock again each time
`sending` is submitted. The dashboard's protections do not apply to changes made through
the API.

## 9. What was tested
25 request tests passed using Laravel 13 framework components from source, SQLite, and
stand-in models and AddBookRequest built from your description. All views compiled.

Not tested: your actual project, `bootstrap/app.php` registration, MySQL (including row
locking), CSRF and throttle middleware, the Vite build, and the Flutter app.
