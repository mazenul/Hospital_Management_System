# Changelog

All notable changes to this project are recorded here, newest first.

## 2026-12-24: professional update

The application can now be installed from this repository, looks the same on every page and is safer.

### Added

- `database/schema.sql` and `database/sample_data.sql`. The schema was written from the code, so compare it with any older database
- `php/layout.php` with the shared header, footer and access checks
- README with setup steps, roles and limitations
- Database settings can be changed with environment variables
- A "student project" line on every page

### Changed

- One design and one stylesheet, `assets/css/style.css`, in place of 13 separate files
- `Pages/` is now `pages/`, `image/` is `assets/images/` and `emergancy.html` is `emergency.html`
- All pages share one database connection
- `doctor_info.php` and `patient_info.php` are now part of `doctor.php` and `patient.php`
- Home page photos are smaller, so the page loads faster
- Doctor and patient pages answer visitors without access with a sign-in link

### Fixed

- Links and images on the main `index.html` were broken
- The admin page could be opened without signing in
- Form input could change database commands (SQL injection)
- User text is escaped before it is shown
- Sign-up accepted the Admin role when the form was altered
- Bills showed $ while prices were in BDT

### Removed

- Empty pages: `about.html`, `blogs.html`
- Pages with PHP code that could not run as HTML: `appointment.html`, `doctor.html`, `medicaltest.html`, `patient.html`
- Replaced pages: `admin.html`, `bloodbank.html` and the second `index.html`
- PHP files used only by those pages or not at all: `add_medicaltest.php`, `add_test.php`, `delete_doctor.php`, `delete_patient.php`, `display_tests.php`, `doctor_appointments.php`, `doctor_content.php`, `get_doctors.php`, `patient_content.php`, `remove_medicaltest.php`, `search_doctor.php`, `search_patient.php`
- Editor settings: `.vscode/` and `.hintrc`

### Still open

- Passwords use MD5 and should move to `password_hash()`
- Forms have no CSRF protection
- The blood bank accepts orders without signing in and does not check the stock

---

## How to use this file

Add a new section at the top for each update, with the date and a short list under **Added**, **Changed**, **Fixed** or **Removed**.
