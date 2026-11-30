# Apply the carrot orange theme

This update gives your existing TFA8 project a carrot-orange interface. It contains the dashboard, customer and user pages, login and registration pages, profile layout, and shared design files.

## Preview

Open DESIGN_PREVIEW.html in your browser. Use the top buttons to view the sample dashboard, customer list, form, sign-in page, and registration page. Resize the window to see the responsive layouts. The preview uses fictional records; forms do not submit.

## Apply to your project

1. Extract the ZIP completely.
2. Open the extracted folder containing project-files and DESIGN_PREVIEW.html in VS Code.
3. Open Terminal > New Terminal in that folder.
4. Run this command to merge the design files into your existing project:

```powershell
robocopy ".\project-files" "C:\xampp\htdocs\minoza\pos-tfa8" /E /R:1 /W:1
```

5. Check that the FAILED column is 0. Extra destination files are expected because your project contains Laravel and Breeze files that are not part of this design update.
6. Clear the compiled views:

```powershell
cd "C:\xampp\htdocs\minoza\pos-tfa8"
php artisan view:clear
```

7. If your development server is already running, leave it running. Otherwise, start it with `php artisan serve`.
8. Open http://127.0.0.1:8000 and refresh with Ctrl + F5.

This package contains only `resources/views` and `public/css` under project-files. Apply it to the project you already created. Keep your current database configuration and records. The update uses your existing routes, controllers, models, and authentication.

No npm build is needed specifically for the custom theme stylesheet. If you have not finished the original project's initial setup, finish its dependency install, database migrations, and initial npm build first.

## Design details

- Carrot-orange buttons and highlights with warm cream backgrounds.
- A sidebar and compact navigation on narrow screens.
- Rounded summary cards and customer/user tables.
- Consistent create, edit, and detail pages.
- Matching login, registration, password, and profile views.
- Local SVG icons and a CSS illustration with no external image or font downloads.

## Verification

The source was checked for view/component/route references, CSRF and method directives, form structure, and CSS structure. Key text colors were checked against their backgrounds for readability. The preview HTML is generated from the actual templates with sample substitutions; it is not a PHP runtime. A working browser renderer and PHP interpreter were unavailable in the preparation environment. Check the theme in your running app, and run `php artisan test` on your completed PHP installation.
