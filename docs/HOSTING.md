# Hosting the Laravel application

The hosted application must run PHP and connect to a persistent database. Use a host that supports PHP 8.2 or newer, Laravel's extensions, Composer, and a MySQL or MariaDB database. These steps describe the server configuration; the exact buttons and paths depend on the hosting provider you choose.

## Prepare the app

1. Finish local setup, run `php artisan test`, and test registration and both management sections in the browser.
2. Commit and push the generated app to GitHub.
3. Build the frontend with `npm ci` followed by `npm run build`. If the host does not build Node.js assets, upload the resulting `public/build` folder with the deployment. It is normally excluded from Git by Laravel.

## Configure the host

1. Upload or clone the app into a directory that the web server does not expose directly.
2. Set the domain's document root to **the app's `public` directory**. For example, use `/home/ACCOUNT/pos-tfa8/public`. Keep `artisan`, `composer.json`, `app`, `vendor`, and `.env` outside the public document root.
3. Create a MySQL database and database user in the hosting control panel. Grant that user access to the new database.
4. Create the production `.env` from `.env.example`, then set the actual URL and database credentials:

   ```dotenv
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://YOUR_DOMAIN

   DB_CONNECTION=mysql
   DB_HOST=YOUR_DATABASE_HOST
   DB_PORT=3306
   DB_DATABASE=YOUR_DATABASE_NAME
   DB_USERNAME=YOUR_DATABASE_USER
   DB_PASSWORD="YOUR_DATABASE_PASSWORD"

   SESSION_SECURE_COOKIE=true
   ```

5. Enable HTTPS for the domain before using secure session cookies.
6. Allow the web-server account to write to `storage` and `bootstrap/cache` using the host's ownership and permissions controls.

## Install and start the deployment

In the server terminal, run from the application directory:

```bash
composer install --no-dev --optimize-autoloader
php artisan key:generate
php artisan migrate --force
php artisan optimize
```

Generate `APP_KEY` once for the initial deployment, then preserve that key in later deployments. The development key is not committed to GitHub.

The customer seed data is optional on the host. If you want those demonstration records, run `php artisan db:seed --force` once. Register your own account through the hosted `/register` page. The project has no preset login credentials.

If you need password reset email delivery, configure `MAIL_MAILER=smtp` and the SMTP settings supplied by your mail provider. The local `log` mailer records email content without delivering it.

## Check the public site

- Open the domain and register an account.
- Log out, then visit `/customers` and `/users` directly. Both must redirect to `/login`.
- Log back in and create, view, edit, and delete a temporary customer and a separate temporary user.
- Confirm styling loads from the built assets and forms submit over HTTPS.
- Restart or redeploy the app once and confirm the database records persist.
- Submit the real hosted URL with the GitHub URL.

If you choose a host that supplies deployment commands or environment variables through a dashboard, use those controls for the equivalent configuration. The account, domain, and database details must come from that host.

Reference: [Laravel deployment documentation](https://laravel.com/docs/12.x/deployment).
