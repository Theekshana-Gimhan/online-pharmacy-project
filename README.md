# Online Pharmacy System

University coursework (early 2025): an online pharmacy with a customer storefront and an admin panel, written in plain PHP and MySQL. The original project proposal is in `Proposal pharmacy sytem E5.docx`.

## Features

**Customers**
- Browse medicines by category
- Search medicines
- Sign in and place orders

**Admin panel**
- Manage medicines, including image upload
- Manage categories
- Manage orders and update their status
- Manage admins and customer accounts, including password changes

## Tech

PHP, MySQL (mysqli), HTML, CSS, JavaScript. No framework.

## Run locally

1. Install a local PHP and MySQL stack such as XAMPP.
2. Copy the `pharmacy-project v1` folder into the web root as `pharmacy-project`.
3. Create a database named `pharmacy-system` and import `pharmacy-project v1/pharmacy-system.sql`.
4. Set the database credentials in `config/constants.php`.
5. Open http://localhost/pharmacy-project/ for the storefront, or `/admin/` for the admin panel.

## Known limitations

This was written as a learning project and is not safe to deploy. Looking back at it, these are the problems I would fix:

| Problem | Where | How I would fix it today |
|---|---|---|
| SQL injection | Most queries build SQL from request values, for example the admin delete pages use `WHERE id=$id` | Prepared statements with bound parameters (PDO or `mysqli_prepare`) |
| Weak password hashing | Passwords are stored as unsalted MD5 | `password_hash()` and `password_verify()` |
| No output escaping | Database values are printed into HTML as is, which allows stored XSS | Escape all output with `htmlspecialchars()`, or use a templating engine that escapes by default |
| No CSRF protection | Forms and delete links have no token, and deletes run on GET requests | CSRF tokens on every form, and POST for any change |
| Unchecked file uploads | Medicine images are saved without checking the file's real type | Check MIME type and extension, rename files, and store them outside the web root |
| Credentials in code | Database settings are hard-coded in `config/constants.php` | Environment variables |

The products I build now use typed backends, an ORM or parameterised queries, schema validation on every request, and automated tests in CI.
