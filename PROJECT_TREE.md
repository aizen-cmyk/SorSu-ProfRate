# Project Tree

Generated from the project directory tree. Dependency and runtime-generated directories are omitted.

```text
reyt
|-- .vscode
|-- images
|   |-- banner.png.jpg
|   \-- logo.png
|-- profrate
|   |-- app
|   |   |-- Console
|   |   |   \-- Commands
|   |   |       \-- MakeAdmin.php
|   |   |-- Http
|   |   |   |-- Controllers
|   |   |   |   |-- Admin
|   |   |   |   |   |-- AuthController.php
|   |   |   |   |   |-- DashboardController.php
|   |   |   |   |   |-- PersonController.php
|   |   |   |   |   \-- UserController.php
|   |   |   |   |-- Auth
|   |   |   |   |   |-- LoginController.php
|   |   |   |   |   |-- PasswordController.php
|   |   |   |   |   \-- SocialAuthController.php
|   |   |   |   |-- Controller.php
|   |   |   |   |-- PeopleController.php
|   |   |   |   \-- ProfileController.php
|   |   |   \-- Middleware
|   |   |       \-- EnsureUserIsAdmin.php
|   |   |-- Models
|   |   |   |-- Person.php
|   |   |   |-- SocialAccount.php
|   |   |   \-- User.php
|   |   \-- Providers
|   |       \-- AppServiceProvider.php
|   |-- bootstrap
|   |   |-- app.php
|   |   \-- providers.php
|   |-- config
|   |   |-- admin.php
|   |   |-- app.php
|   |   |-- auth.php
|   |   |-- cache.php
|   |   |-- database.php
|   |   |-- filesystems.php
|   |   |-- hashing.php
|   |   |-- logging.php
|   |   |-- mail.php
|   |   |-- queue.php
|   |   |-- services.php
|   |   |-- session.php
|   |   \-- view.php
|   |-- database
|   |   |-- factories
|   |   |-- migrations
|   |   |   |-- 0001_01_01_000000_create_users_table.php
|   |   |   |-- 0001_01_01_000001_create_cache_table.php
|   |   |   |-- 0001_01_01_000002_create_jobs_table.php
|   |   |   |-- 2026_10_14_000001_create_social_accounts_table.php
|   |   |   |-- 2026_10_14_000002_create_people_table.php
|   |   |   |-- 2026_10_14_000003_create_password_reset_tokens_table.php
|   |   |   \-- 2026_10_14_000004_create_sessions_table.php
|   |   \-- seeders
|   |       |-- AdminUserSeeder.php
|   |       \-- DatabaseSeeder.php
|   |-- public
|   |   |-- images
|   |   |   |-- banner.png.jpg
|   |   |   \-- logo.png
|   |   |-- storage
|   |   |   \-- .gitignore
|   |   |-- index.php
|   |   |-- script.js
|   |   |-- style.css
|   |   \-- theme.js
|   |-- resources
|   |   \-- views
|   |       |-- admin
|   |       |   |-- auth
|   |       |   |   \-- login.blade.php
|   |       |   |-- people
|   |       |   |   |-- form.blade.php
|   |       |   |   \-- index.blade.php
|   |       |   |-- users
|   |       |   |   \-- index.blade.php
|   |       |   \-- dashboard.blade.php
|   |       |-- auth
|   |       |   |-- login.blade.php
|   |       |   \-- reset-password.blade.php
|   |       |-- errors
|   |       |   \-- 404.blade.php
|   |       |-- layouts
|   |       |   |-- admin.blade.php
|   |       |   \-- app.blade.php
|   |       \-- pages
|   |           |-- about.blade.php
|   |           |-- courses.blade.php
|   |           \-- home.blade.php
|   |-- routes
|   |   |-- api.php
|   |   |-- console.php
|   |   \-- web.php
|   |-- storage
|   |   \-- app
|   |       |-- private
|   |       |   \-- .gitignore
|   |       \-- public
|   |           \-- .gitignore
|   |-- tests
|   |   |-- Feature
|   |   |   |-- AdminAccessTest.php
|   |   |   |-- AdminPeopleTest.php
|   |   |   |-- AuthenticationTest.php
|   |   |   \-- ProfileTest.php
|   |   |-- Unit
|   |   \-- TestCase.php
|   |-- .env
|   |-- .env.example
|   |-- .gitignore
|   |-- .phpunit.result.cache
|   |-- artisan
|   |-- composer.json
|   |-- composer.lock
|   \-- phpunit.xml
|-- about.html
|-- Composer-Setup.exe
|-- courses.html
|-- index.html
|-- main.html
|-- PROJECT_LOG (1).md
|-- PROJECT_LOG.md
|-- script.js
|-- style.css
\-- theme.js
```
