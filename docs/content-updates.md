# Content update & preview guide — Gleab website

This document explains how to update content and preview changes locally. The website is intentionally simple — all content is file-based so it's easy to update without a CMS.

1) Editing page content (PHP/HTML)
- Files are in the project root: `index.php`, `about.php`, `courses.php`, `admissions.php`, `news.php`, `impact.php`, `contact.php`.
- Edit the page text, headings or layout directly in those files. Use the shared header/footer in `inc/header.php` and `inc/footer.php` for navigation and site-wide metadata.

2) Updating the course catalogue
- Course data is stored in `data/courses.json`. Each item contains id, title, short, skills (array), duration, cert, entry, and category.
- To update manually: open `data/courses.json` and edit JSON. Use valid JSON format.
- To import from Excel: export workbook to CSV and run the provided helper:

```powershell
php tools/import_courses_from_csv.php data/courses.csv data/courses.json
```

3) Adding/updating images and icons
- Put images into `assets/img/` and reference them with `/assets/img/<name>`. Keep images reasonably sized for fast load.
- Replace placeholder SVGs (logo.svg, hero-placeholder.svg) with your official brand assets.

4) Forms and submission data
- Forms submit to: `api/contact.php` and `api/enroll.php`. These endpoints perform basic validation and write to `data/contact_submissions.json` and `data/enrollments.json` respectively.
- For production use, swap file-based storage for a database and configure an SMTP provider for email notifications.

Admin panel
- A simple admin UI is available at `/admin/` for non-technical editors. Use it to:
  - Add, edit and delete courses (updates `data/courses.json`)
  - Add, edit and delete news & events (updates `data/news.json`). Use the editor to upload hero images for news — image files are saved to `assets/uploads/news/`.
  - View incoming enrolments (`data/enrollments.json`) and contact messages (`data/contact_submissions.json`) and export CSV
  - Edit site-wide content (stored in `data/site_content.json`)

Note: Admin actions that modify content create simple timestamped backups of the affected JSON files (e.g., `data/news.json.bak.20251128_120000`).

Security note: change default credentials in `inc/admin.php` and secure your environment before deploying.

5) Tailwind CSS and builds
- For design changes and utilities, edit `src/css/main.css` and run `npm run build:css` to regenerate `assets/css/main-built.css`.
- While developing you can run `npm run watch:css` to rebuild on changes.

6) Local preview (quick)
- Start local PHP server from project root:

```powershell
php -S localhost:8000 -t .
```

Open http://localhost:8000 in your browser. If you build tailwind locally, re-run `npm run build:css` to pull the latest styles.

7) Production deployment suggestions
- Copy files to any PHP-enabled hosting (Apache/nginx + PHP). Add environment variables to configure email or database.
- Preferations:
  - Put `data/` somewhere secure (not publicly writable), or use a DB.
  - Ensure file permissions are correct and keep backups of `data/*.json`.

8) Quick troubleshooting
- If a missing image or page shows a 404, check path and make sure files are uploaded.
- Keep `data/courses.json` valid JSON. You can lint it with any JSON linter.

If you want, I can build an admin UI for non-technical content editors (add/edit courses, manage applications) — tell me which parts you'd like editable and I will scaffold a safe admin interface.
