# Zippy Used Autos Midterm Project

This starter project follows the MVC pattern and matches the required pages for the midterm.

## Folder Layout

- `index.php` = public homepage
- `admin/` = admin backend
- `controllers/` = request handling
- `model/` = database logic
- `view/` = page templates
- `assets/css/` = responsive styles
- `database.sql` = database schema + seed data from the provided Excel file

## Setup Steps in XAMPP

1. Copy the `zippyusedautos` folder into `htdocs`.
2. Open phpMyAdmin.
3. Create or import the `zippyusedautos` database by running `database.sql`.
4. Make sure Apache and MySQL are running.
5. Visit:
   - Public site: `http://localhost/zippyusedautos/`
   - Admin site: `http://localhost/zippyusedautos/admin/`

## What Is Already Included

- All vehicles display on first load
- Default sorting by price descending
- Sort by year descending or price descending
- One filter at a time for make, type, or class
- Admin vehicle list with delete option
- Add/delete pages for makes, types, and classes
- Add vehicle page
- Responsive CSS
- MVC folder structure

## Notes

- The admin area is intentionally separate from the public homepage.
- The base URLs are written for a project folder named `zippyusedautos` inside `htdocs`.
- If you rename the folder, update the `/zippyusedautos` links in the views and controllers.
