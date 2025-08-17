# Game Management

A Laravel project using [Herd](https://herd.dev/) as the development environment, featuring [Livewire](https://laravel-livewire.com/) for reactive components, [Flux](https://github.com/laravel-flux/flux) for modern frontend workflows, and SQLite as the default database.

## Features

- **Laravel:** Robust PHP web framework.
- **Herd:** Fast, native Laravel development environment for macOS.
- **Livewire:** Dynamic, reactive user interfaces without leaving Laravel.
- **Flux:** Full-stack framework for modern Laravel applications (SSR, hydration, etc).
- **SQLite:** Lightweight, file-based database for easy setup and development.

## Getting Started

### Prerequisites

- [Herd](https://herd.dev/) installed (recommended for macOS)
- PHP (via Herd)
- Composer
- Node.js & npm/yarn (for Flux)
- Git (optional)

### Installation

1. **Clone the Repository**
    ```bash
    git clone https://github.com/Jett1423/LaraHerd.git
    cd LaraHerd
    ```

2. **Install Dependencies**
    ```bash
    composer install
    ```

3. **Install JS Dependencies for Flux**
    ```bash
    npm install
    # or
    yarn install
    ```

4. **Environment Setup**
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

5. **Database Setup**
    - By default, the project uses SQLite. The `.env` is already set up for this.
    - Create the SQLite database file:
        ```bash
        touch database/database.sqlite
        ```

6. **Run Migrations**
    ```bash
    php artisan migrate
    ```

7. **Start the Development Server via Herd**
    - Open Herd and select this project, or run:
        ```bash
        herd start
        ```

8. **Run Flux for Frontend Development**
    ```bash
    npm run dev
    # or
    yarn dev
    ```

## Usage

- Visit `http://localhost` (or your Herd-generated domain) to view your app.
- Build UIs using Livewire and leverage Flux for SSR and hydration.

## Useful Commands

- `php artisan serve` — Start Laravel server (if not using Herd)
- `php artisan migrate:fresh` — Reset and re-run migrations
- `npm run build` — Compile assets for production

## Learn More

- [Laravel Documentation](https://laravel.com/docs)
- [Livewire Documentation](https://laravel-livewire.com/docs)
- [Flux Documentation](https://github.com/laravel-flux/flux)
- [Herd Documentation](https://herd.dev/docs)

## License

[MIT](LICENSE)

---

Feel free to update this README with project-specific details!
