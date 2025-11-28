Run with Docker (no PHP install required)
- If you have Docker Desktop installed you can run the site without installing PHP locally.

PowerShell (from project root):

```powershell
docker compose up --build
# open http://localhost:8000
```

This will run a PHP Apache server in a container and serve your project on port 8000. To stop the container:

```powershell
docker compose down
```

Install PHP on Windows (optional)
- If you prefer to run PHP natively, install PHP using one of these methods (choose one):

1) Chocolatey (if you have choco):
```powershell
choco install php
php -v
```

2) winget (Windows 10/11):
```powershell
winget install --id=PHP.PHP -e --source winget
php -v
```

3) Manual installer: download a stable PHP build from https://windows.php.net/download/ and follow steps on the site to add php.exe to your PATH. Then verify:
```powershell
php -v
```

Note: If PHP is not on PATH, PowerShell will show "php : The term 'php' is not recognized ..."
# Gleab Skills Training Institute — Website (Prototype)

Professional, responsive, static/PHP website scaffold for Gleab Skills Training Institute.

Built with: HTML + TailwindCSS + light PHP.

Color palette
- Primary: #8BC34A, #4CAF50
- Secondary: #1B5E20, #FFFFFF
- Accent: #AED581

Quick run (Windows PowerShell)

1. Install dependencies (Node + npm) if you want to build Tailwind locally.

```powershell
npm install
npm run build:css   # builds /assets/css/main-built.css
php -S localhost:8000 -t .
```

Or use the built-in CSS in `/assets/css/main-built.css` (already included) and run the PHP server:

```powershell
php -S localhost:8000 -t .
```

Open http://localhost:8000

Troubleshooting Tailwind / npm install
- If `npm install` fails with an ETARGET or similar error, your npm registry may be configured to a private cache that doesn't include the requested package version. Try these steps:

1. Check which registry npm is using:
```powershell
npm config get registry
```

2. If it is not `https://registry.npmjs.org/`, temporarily set it and retry:
```powershell
npm config set registry https://registry.npmjs.org/
npm cache clean --force
npm install
```

3. You can also install the latest Tailwind directly if a specific version is not available:
```powershell
npm install --save-dev tailwindcss@latest
```

4. If you prefer to skip installing Node / Tailwind locally, you can still preview the website using the prebuilt stylesheet:
```powershell
php -S localhost:8000 -t .
```

Alternative: create a one-off build using npx (downloads the package temporarily) — useful if you don't want to install locally

```powershell
npx tailwindcss@latest -i ./src/css/main.css -o ./assets/css/main-built.css --minify
```

If that npx run fails with a permissions/registry error, use the registry troubleshooting steps above to restore access to the npm registry.

Preview helper
- Use `/preview.php` to quickly open all pages while developing: http://localhost:8000/preview.php

Content updates
- See `docs/content-updates.md` for full instructions on editing content, importing courses, and updating images or forms.

Notes
- The site includes sample course data at `data/courses.json` — replace with your Excel-derived data.
- Forms submit to PHP handlers in `api/` — update to integrate with email or a database for production.

Admin user interface (for non-technical editors)
- A basic admin panel is included at `/admin/` to manage courses, edit site content and view applications.
- For security: set environment variables to control admin credentials on your server (recommended) or change `inc/admin.php` before you deploy.
	- Recommended (environment variables):
		- ADMIN_USERNAME — admin username
		- ADMIN_PASSWORD — admin password (set this on the server; do not commit secrets)
		Example (PowerShell):
		```powershell
		setx ADMIN_USERNAME "admin"
		setx ADMIN_PASSWORD "yourStrongPasswordHere"
		# close & reopen your shell (or use refreshenv) then visit /admin/login.php
		```
- The admin app writes updates to `data/courses.json`, `data/site_content.json` and `data/news.json` (backups are made automatically when content is changed). Images uploaded via the admin are stored in `/assets/uploads/` (subfolders like `/assets/uploads/news/`), and uploads are excluded from the repository via `.gitignore`.

Security notes and CSRF protection
- The admin UI now requires a session-based login and includes CSRF protection on all administrative POST forms.
- Before exposing the admin panel to the Internet:
	- Set strong credentials via environment variables (do not leave the default password in the project)
	- Run the site over HTTPS and consider IP-restricting /admin/ or adding an additional authentication layer (OAuth, SSO, or a reverse-proxy auth)


Importing course data from Excel

1. Export your spreadsheet to CSV & save as `/data/courses.csv`.
2. Run the import helper script to convert CSV → JSON for the site:

```powershell
php tools/import_courses_from_csv.php data/courses.csv data/courses.json
```

This will overwrite `/data/courses.json`.

Security & Production
- Replace file-based storage with a database for production, add proper input validation, rate-limiting and email confirmation with SMTP.
