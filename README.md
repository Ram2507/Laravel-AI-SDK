# Laravel AI Media Demo

This project is a Laravel 13 demo app built with the Laravel AI SDK. It includes:

- AI image generation with optional reference image uploads
- AI text-to-speech generation with language and voice controls
- A standard Laravel frontend powered by Vite

## Tech Stack

- PHP 8.3+
- Composer 2+
- Node.js 20+ and npm
- MySQL / MariaDB or SQLite
- An AI provider API key

The current AI configuration defaults text, image, and audio generation to OpenAI, so the fastest setup path is to provide an `OPENAI_API_KEY` in your `.env` file.

## Local Setup

### 1. Clone or Download the Project

```bash
git clone <your-repository-url>
cd <your-project-folder>
```

If you downloaded a ZIP from GitHub, extract it and open the project folder in your terminal.

### 2. Install Dependencies

```bash
composer install
npm install
```

### 3. Create the Environment File

Copy `.env.example` to `.env`.

macOS / Linux:

```bash
cp .env.example .env
```

Windows Command Prompt:

```bat
copy .env.example .env
```

### 4. Configure `.env`

At minimum, update these values in `.env`:

```env
APP_NAME="Laravel AI Media Demo"
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravelai
DB_USERNAME=root
DB_PASSWORD=

OPENAI_API_KEY=your_openai_api_key
```

Notes:

- Create the database before running migrations if you use MySQL or MariaDB.
- The app stores sessions, cache, and queue data in database tables, so migrations are required.
- If you want to use another provider, update the relevant API key in `.env` and adjust `config/ai.php` if needed.

#### SQLite Option

If you prefer SQLite for local setup, create a database file such as `database/database.sqlite` and update `.env` like this:

```env
DB_CONNECTION=sqlite
DB_DATABASE=/full/path/to/database/database.sqlite
```

### 5. Generate the App Key, Run Migrations, and Link Storage

```bash
php artisan key:generate
php artisan migrate
php artisan storage:link
```

`php artisan storage:link` is required because generated images and MP3 files are saved to the public storage disk.

### 6. Start the Application

Recommended:

```bash
composer run dev
```

This starts:

- the Laravel development server
- the queue listener
- the Vite development server

If you prefer separate terminals, run:

```bash
php artisan serve
npm run dev
php artisan queue:listen --tries=1
```

Then open:

```text
http://127.0.0.1:8000
```

## One-Command Bootstrap

After your `.env` file is configured and your database already exists, you can use the built-in setup script:

```bash
composer setup
php artisan storage:link
```

`composer setup` will:

- install Composer dependencies
- create `.env` if it does not exist
- generate the app key
- run migrations
- install npm packages
- build frontend assets

## Available Pages

- `/` - Laravel welcome page
- `/ai-media-demo` - image generation demo
- `/ai-tts-demo` - text-to-speech demo

## Production Build

To compile frontend assets for production:

```bash
npm run build
```

If you deploy with Apache or Nginx, point the web server document root to the `public/` directory.

## Running Tests

```bash
composer test
```

## Troubleshooting

- If image or speech generation fails, confirm your AI provider API key is valid and available in `.env`.
- If generated files return 404 errors, run `php artisan storage:link` and confirm `APP_URL` matches the URL you use locally.
- If you see session, cache, or queue table errors, run `php artisan migrate`.
