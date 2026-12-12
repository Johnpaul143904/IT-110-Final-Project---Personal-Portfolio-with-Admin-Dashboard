# Personal Portfolio with Admin Dashboard

IT 110 — Web Systems and Technologies | Caraga State University

## Overview

A database-driven personal portfolio with a public website and a private administration dashboard. Visitors can explore the owner's profile, skills, projects, education and experience, and send contact messages. The portfolio owner can manage content without editing source code.

## Features

- Public portfolio with responsive layout.
- Owner-only sign-in and protected management pages.
- Home, biography, hobbies, skills, projects, experience and contact information management.
- Project creation, editing and deletion using FormKit and Laravel Form Requests.
- Image uploads for profile, hobbies, skills and projects.
- Contact form and private inbox with read/unread status, search, filtering and deletion.
- Dynamic dashboard with database statistics, recent messages and quick navigation.

### Contact and Social Media Management

- Add, edit, and delete contact links.
- Support for email, phone, location, and social media.
- Control public visibility of contact information.
- Customize contact display order.
- Dynamic contact information in the public portfolio.
- Clickable email, phone, and social media links.
- Responsive contact section with a messaging form.
- Owner-only access and server-side validation.

## Technology Stack

| Technology | Purpose |
| --- | --- |
| Laravel 13 | Backend framework |
| PHP | Server-side language |
| Vue 3 and TypeScript | Frontend |
| Inertia.js 3 | Laravel–Vue integration |
| FormKit | Project form management |
| Tailwind CSS 4 | Admin interface styling |
| PostgreSQL | Database |
| Laravel Fortify | Authentication |
| Laravel Wayfinder | Route generation |
| Lucide Vue | Icons |
| Vite+ | Development and production builds |

## Prerequisites

- PHP 8.5 recommended (development environment); PHP extensions including PDO PostgreSQL (`pdo_pgsql`) and Fileinfo.
- Composer 2
- Node.js compatible with the locked frontend dependencies (Node 22.12+ or a compatible newer release) and npm
- PostgreSQL and optionally pgAdmin
- Git
- Windows PowerShell for the custom `composer run dev` script

## Installation

### 1. Clone the repository

```bash
git clone <YOUR_REPOSITORY_URL>
cd <CLONED_REPOSITORY_FOLDER>
```

Replace the placeholders with your actual repository URL and folder name.

### 2. Install dependencies

```bash
composer install
npm ci
```

### 3. Create the environment file

Windows PowerShell:

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

Do not overwrite an existing configured `.env` file.

### 4. Configure PostgreSQL

Create an empty database named `portfolio_db` using pgAdmin or PostgreSQL. Update the local `.env` file:

```dotenv
APP_NAME="Personal Portfolio"
APP_URL=http://localhost:8000
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=portfolio_db
DB_USERNAME=postgres
DB_PASSWORD="YOUR_DATABASE_PASSWORD"
```

Use your actual database name, username, port and password.

### 5. Configure the demo owner

Add or update these values in `.env`:

```dotenv
OWNER_NAME="Portfolio Owner"
OWNER_EMAIL=owner@example.com
OWNER_PASSWORD="YOUR_PRIVATE_PASSWORD"
```

Choose a private password of at least 12 characters. The owner seeder reads these values through the portfolio configuration, hashes the password, marks the account as the owner and sets its email verification timestamp.

### 6. Initialize the database and storage

```bash
php artisan config:clear
php artisan migrate
php artisan db:seed
php artisan storage:link
```

The database seeder should call OwnerSeeder, ProfileSeeder, HobbySeeder, SkillSeeder and ExperienceSeeder. Run seeding on a fresh database. Re-running seeders may reset the owner's password or restore initial content. Existing uploaded files and local database records are not automatically transferred by Git.

### 7. Run the application

On Windows:

```powershell
composer run dev
```

This starts the Laravel server, queue listener and Vite development server. The custom PowerShell script configures a writable PHP upload temporary directory.

Alternatively, run these commands in separate terminals on a compatible environment:

```bash
php artisan serve --no-reload
```

```bash
npm run dev
```

```bash
php artisan queue:listen --tries=1
```

Ensure PHP has a writable temporary directory for image uploads.

Open [http://localhost:8000](http://localhost:8000). Sign in at `/login` using the owner credentials configured locally, then open `/dashboard`.

## Main Pages

| Page | URL | Access |
| --- | --- | --- |
| Public portfolio | `/` | Public |
| Login | `/login` | Guest |
| Dashboard | `/dashboard` | Owner |
| Home management | `/admin/home` | Owner |
| About and hobbies | `/admin/about` | Owner |
| Skills | `/admin/skills` | Owner |
| Projects | `/projects` | Owner |
| Experience | `/admin/experience` | Owner |
| Contact information | `/admin/contact` | Owner |
| Messages | `/admin/messages` | Owner |

## Security

- Laravel authentication and hashed passwords.
- Owner middleware protects administrative routes and management requests.
- Laravel Form Requests validate submitted data on the server.
- Image uploads are validated by file type and size.
- Contact submissions are rate-limited to five requests per minute.
- Message read status is controlled by protected administrative routes.
- Local credentials and application secrets must remain outside version control.

## Browser Checks

The developer reported that final system testing was satisfactory. The following checklist records the expected behavior; confirm each individual result before marking it as passed in the submitted README.

| Check | Expected result | Result |
| --- | --- | --- |
| Add, edit and delete projects | Changes persist and appear on the public portfolio after refresh | Confirm |
| Invalid project input | Validation message; no invalid record saved | Confirm |
| Signed-out access | Redirect to sign-in | Confirm |
| Signed-in non-owner access | Project management denied | Confirm |
| Responsive layout | Usable on phone and desktop | Confirm |
| Contact and inbox | Message saved, displayed and marked as read | Confirm |
| Dashboard | Counts match database records | Confirm |

Optional development checks:

```bash
php artisan migrate:status
php artisan route:list
composer validate
npm run build
npm run types:check
```

## Screenshots

Add actual screenshots to `docs/screenshots/` and use the following filenames (or update the paths). Remove this instruction after adding the images.

### Public Portfolio

![Public portfolio](docs/screenshots/portfolio-home.png)

### Admin Dashboard

![Admin dashboard](docs/screenshots/admin-dashboard.png)

### Project Management

![Project management](docs/screenshots/portfolio-projects.png)


## Video Demonstration

Video link: **[Insert your accessible video demonstration URL]**

The recording includes implementation of Add Project or Edit Project from backend to frontend, browser testing, and a system walkthrough including completed bonus features.

## Developer

- Name: John Paul Toyco
- Course: BS Information Technology
- Subject: IT 110 — Web Systems and Technologies
- Institution: Caraga State University
- Section: FGNOW1
