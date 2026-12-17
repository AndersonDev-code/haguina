# Haguina – Chadian Music Streaming Platform

Haguina is a music streaming platform dedicated to promoting, distributing and showcasing Chadian music.

The project aims to connect listeners and artists through a digital platform where artists can share their music and listeners can discover Chadian musical talent.

## Project Overview

Haguina is being developed with three main user roles:

- **Listener:** Discover music, listen to tracks and follow artists.
- **Artist:** Manage an artist profile, publish music and share content.
- **Administrator:** Supervise and manage the platform.

## Technologies

| Component | Technology |
|---|---|
| Backend | Laravel 12 |
| Language | PHP 8.2 |
| Database | MySQL |
| Frontend | Blade, HTML, CSS, JavaScript |
| ORM | Eloquent |
| Authentication | Laravel |
| Local environment | XAMPP |

## Main Features

The platform is being developed around the following features:

- User registration and authentication.
- Listener and artist accounts.
- Artist profile management.
- Music publishing and management.
- Music genres and albums.
- Free and premium listening options.
- Artist publications and stories.
- Administrative management and moderation.

**Project status:** Under active development. Features are being implemented progressively.

## Local Development Setup

### Requirements

- PHP 8.2 or higher
- Composer
- MySQL
- Git
- XAMPP (recommended for local development)

### 1. Clone the repository

```bash
git clone https://github.com/AndersonDev-code/haguina.git
cd haguina
```

### 2. Install dependencies

```bash
composer install
```

### 3. Configure the environment

```bash
copy .env.example .env
php artisan key:generate
```

Configure your database credentials in the `.env` file.

### 4. Create the database

Start MySQL from XAMPP and create a database named `haguina`.

### 5. Run migrations

```bash
php artisan migrate --seed
```

### 6. Start the development server

```bash
php artisan serve
```

Open the application at:

http://127.0.0.1:8000

## Project Structure

The project follows Laravel's application structure:

- `app/` – Models, controllers and application logic.
- `database/` – Migrations and seeders.
- `resources/views/` – Blade templates.
- `routes/` – Application routes.
- `public/` – Public assets such as CSS, JavaScript and images.

## Development and Contributions

Contributions and collaboration are organized through Git branches and Pull Requests.

Before starting a feature:

```bash
git switch main
git pull origin main
git switch -c feature/your-feature-name
```

After completing the work:

```bash
git add .
git commit -m "feat: describe your changes"
git push -u origin feature/your-feature-name
```

Open a Pull Request on GitHub for review before merging into `main`.

Never commit `.env` files, passwords, API keys or database credentials.

## Author

**Penda Anderson**

GitHub: [AndersonDev-code](https://github.com/AndersonDev-code/)
