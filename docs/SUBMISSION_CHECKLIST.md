# TFA8 submission checklist

The activity requires two links: a GitHub repository containing the raw project and database setup files, and a working hosted application. A localhost URL cannot serve as the hosted application link.

## Application requirements

- [ ] The app uses `Route::resource` for customers.
- [ ] The app uses `Route::resource` for users.
- [ ] Both controllers implement `index`, `create`, `store`, `show`, `edit`, `update`, and `destroy`.
- [ ] Breeze registration, login, and logout work.
- [ ] Both resources are protected by `auth` middleware.
- [ ] Logged-out visitors are redirected to login.
- [ ] Logged-in users can use customer and user account management.
- [ ] Create, update, and delete forms include CSRF protection and the correct method directive.
- [ ] Passwords are hashed, and an empty edit password preserves the current password.
- [ ] `php artisan test` passes on the completed installation.

## Put the generated app on GitHub

1. Create a new, empty repository on GitHub, such as `pos-tfa8`.
2. Open a terminal inside **the generated application folder**, where `artisan` and `composer.json` are located.
3. Run these commands, using your actual repository URL in place of the example:

   ```bash
   git init
   git branch -M main
   git add .
   git status
   git commit -m "Implement resource controllers and Breeze authentication"
   git remote add origin https://github.com/YOUR_USERNAME/pos-tfa8.git
   git push -u origin main
   ```

4. Check the repository in your browser. It should contain `app`, `database`, `resources`, `routes`, `artisan`, `composer.json`, `composer.lock`, `package.json`, `package-lock.json`, and the README.
5. Confirm `.env`, `vendor`, and `node_modules` are excluded. `.env.example` belongs in the repository.

The migrations and seeder meet the activity's database-file option. A separate SQL export is unnecessary when you provide those files. If your instructor additionally requests SQL, export your own project database from phpMyAdmin.

## Suggested screenshots

These are useful evidence of the required checks; the supplied activity sheet explicitly requires the two submission links.

- Login and registration pages.
- A logged-out visit to `/customers` or `/users` ending at `/login`.
- The dashboard after login.
- Customer list, add form, details, and edit form.
- User list, add form, details, and edit form.
- The `routes/web.php` resource registrations inside the `auth` group.
- Resource controller methods and route listing with middleware.
- Passing automated tests.
- The hosted app running at its public URL.

Use your actual browser and terminal results after setup.

## Final submission

- [ ] GitHub repository URL opens and the instructor has access.
- [ ] Hosted application URL is live.
- [ ] Hosted code matches the GitHub commit submitted.
- [ ] Hosted registration and login work.
- [ ] Both hosted management sections require authentication.
- [ ] Database migrations and seeders are committed.
- [ ] README setup steps work from a new checkout.
- [ ] Student name, section, professor, and any requested activity cover sheet details are filled in.
