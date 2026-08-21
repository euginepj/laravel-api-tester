# Laravel API Tester (uginepj/laravel-api-tester)

A lightweight, standalone internal API tester interface for Laravel applications. Bypasses cURL network deadlocks on single-threaded dev servers (php artisan serve).

## Installation

Install via Composer:

`ash
composer require euginepj/laravel-api-tester
`

## Configuration

Publish config file (optional):

`ash
php artisan vendor:publish --tag=api-tester-config
`

Publish Blade views for customization (optional):

`ash
php artisan vendor:publish --tag=api-tester-views
`

## Usage

Visit /api-tester in your browser.

- Execute internal HTTP requests against your API routes.
- Bearer tokens are automatically extracted upon login endpoints and inherited across runner consoles.
- Clear or store request presets persistently.
