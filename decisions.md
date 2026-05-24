# Architectural Decisions Log

## Core Framework
- Laravel 10.x backend running on PHP 8.2.
- Local database connection is MySQL (`127.0.0.1:3306`, user: `root`, password: empty, DB: `meal`).

## Frontend Structure
- **No Node.js build system / Vite**: Entire front-end will render via Blade views with Vue 3 and Pinia served from CDN.
- **State Management**: Use global Pinia store initialized on the window. Include a basic custom utility or wrapper to persist selected keys in `localStorage` securely.

## Naming & Style Conventions
- **Controllers**: Thin controllers. Delegate database and business logic to Service classes (`app/Services`).
- **Requests**: Use Laravel Form Requests for input validation.
- **Policies**: Use Laravel Policies to handle role-based authorization checks.
