# Job Board Plugin for Farmart

Developed by: Afaq Ahmad

## Updates Summary
- Implemented front-end job listings with card-style layout and application form including validation errors.
- Added back-end admin features for applicant management with unviewed notifications, printer-friendly views, delete confirmations, and configurable form fields.

## Installation and Usage Guide
1. **Install the Plugin**: Copy the entire plugin directory to your Farmart `plugins` folder.
2. **Run Migrations**: Execute `php artisan migrate` to create the necessary database tables.
3. **Enable Plugin**: Go to the admin panel, navigate to Plugins, and activate the Job Board plugin.
4. **Access Front-end**: Visit `/jobs` to view job listings and apply for jobs.
5. **Admin Management**: In the admin panel, manage jobs under "Jobs" and view applications under "Applications".
6. **Configure Form Fields**: Edit `config/general.php` to add or remove form fields.
7. **Permalink**: The jobs page slug can be changed in `config/general.php` under `jobs_page_slug`.
8. **Cloudflare Integration**: Install the Cloudflare plugin from Botble marketplace and integrate as needed (placeholder added).

## Features Added
- **Front-end User Side**: Card-style job listings with apply buttons, application form for name, phone, email, photo, availability with error handling.
- **Back-end Admin Side**: Jobs category with unviewed application notifications, list of applicants, view/print button for printer-friendly version with logo, delete with confirmation, page to manage job listings, easy permalink placement via config, form field management via config, Cloudflare integration placeholder.