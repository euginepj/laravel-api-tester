# Laravel API Tester (`euginepj/laravel-api-tester`)

A lightweight, standalone internal API tester interface for Laravel applications. Designed to test local API endpoints directly in-memory using `app()->handle()`, bypassing cURL network deadlocks on single-threaded development servers (e.g. `php artisan serve`).

---

## Features

- **Direct In-Memory Request Dispatching**: Runs internal HTTP requests through `app()->handle()`, avoiding self-referential cURL timeouts on single-threaded servers.
- **Request Presets**: Store, run, and delete custom request presets persistently across sessions.
- **Header & Bearer Token Management**: Seamlessly configure custom headers and Bearer authentication tokens.
- **Response Inspection**: View status codes, execution time in milliseconds, target URL, and formatted JSON/response data.
- **Environment Protection**: Restricted strictly to `local` development environments for security.

---

## Requirements

- **PHP**: `^8.2` (Laravel 13 requires PHP 8.3+)
- **Laravel Framework**: `^10.0`, `^11.0`, `^12.0`, or `^13.0`

---

## Installation

Install the package via Composer:

```bash
composer require euginepj/laravel-api-tester
```

The package service provider (`Euginepj\ApiTester\ApiTesterServiceProvider`) will be automatically discovered by Laravel.

---

## Configuration

Publish the package configuration file to `config/api-tester.php`:

```bash
php artisan vendor:publish --tag=api-tester-config
```

### Configuration Options

| Option | Environment Variable | Default | Description |
| --- | --- | --- | --- |
| `enabled` | `API_TESTER_ENABLED` | `true` | Enable or disable the API tester interface. |
| `route_prefix` | `API_TESTER_ROUTE_PREFIX` | `api-tester` | The URL prefix for accessing the tester interface. |
| `api_prefix` | `API_TESTER_PREFIX` | `/api/v1` | Default API prefix prepended to relative endpoints in presets and new consoles. |
| `middleware` | N/A | `['web']` | Middleware stack applied to the tester routes. |
| `default_requests` | N/A | Array of default request presets | Pre-populated requests loaded into the console. |

---

## Publishing Views

If you want to customize the Blade templates, publish the views:

```bash
php artisan vendor:publish --tag=api-tester-views
```

The view files will be published to `resources/views/vendor/api-tester/`.

---

## Usage

1. Start your Laravel development server:
   ```bash
   php artisan serve
   ```
2. Open your web browser and navigate to:
   ```text
   http://localhost:8000/api-tester
   ```
3. Use the interface to:
   - Send direct HTTP requests (`GET`, `POST`, `PUT`, `DELETE`) to your local API endpoints.
   - Save frequently used requests into presets.
   - Inspect JSON responses, status codes, and execution timings.

---

## License

This package is open-sourced software licensed under the [MIT license](LICENSE).
