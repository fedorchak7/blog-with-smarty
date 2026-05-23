# DevBlog — AbeloHost Test Task

A blog built with pure PHP 8.3, MySQL 8.0, and Smarty 5 — no frameworks.

## Stack

| Layer      | Technology              |
|------------|-------------------------|
| Backend    | PHP 8.3 (no frameworks) |
| Database   | MySQL 8.0               |
| Templating | Smarty 5                |
| Styles     | SCSS → CSS              |
| Runtime    | Docker (nginx + php-fpm)|

## Features

- Home page: categories with 3 latest articles each
- Category page: article listing with sort (date / views) and pagination (9 per page)
- Article page: full content, view counter (session-based), 3 related articles
- 404 handling for unknown slugs
- SEO-friendly slug URLs
- Responsive grid layout

## Quick Start

```bash
# 1. Clone and configure
cp .env.example .env          # credentials already match docker-compose defaults

# 2. Start containers
docker-compose up -d --build

# 3. Install PHP dependencies
docker-compose exec php composer install

# 4. Import schema (auto-runs on first mysql container start via initdb.d)
#    If needed manually:
docker-compose exec mysql mysql -u blog_user -pblog_secret blog < database/schema.sql

# 5. Seed data
docker-compose exec php php database/seed.php

# 6. Compile styles (on host)
npx sass styles/main.scss public/assets/css/main.css --style=compressed

# 7. Open http://localhost:8080
```

## Project Structure

```
src/
  Core/         — App, Router, Database (PDO singleton), Controller, Model, SmartyFactory, ErrorHandler
  Controllers/  — HomeController, CategoryController, ArticleController
  Models/       — Category, Article
  Services/     — ViewCounter, ImageGenerator
templates/      — Smarty .tpl files (layouts, pages, partials)
styles/         — SCSS source files
database/       — schema.sql, seed.php
config/         — app.php, database.php, smarty.php (env-based)
docker/         — nginx config, PHP Dockerfile
public/         — document root (index.php, assets/)
```

## Key Design Decisions

- **Many-to-many** via `article_category` pivot — articles belong to one or more categories (3NF)
- **Slug URLs** — SEO-friendly, human-readable
- **PDO singleton** — single connection per request, `EMULATE_PREPARES=false` for real prepared statements
- **Sort whitelist** in `Article::getByCategoryId()` — prevents SQL injection via dynamic ORDER BY
- **Named placeholders** in queries — safer than positional placeholders, prevents param reordering bugs
- **Image path validation** — whitelist extensions, block path traversal (prevents malicious filenames)
- **SmartyFactory** — eliminates Smarty initialization duplication across Controller, Router, ErrorHandler
- **ImageGenerator service** — encapsulates GD image generation, simplifies seeding
- **Session-based view counter** — simple and correct; Redis HyperLogLog (PFADD) would be the production path

## AI Usage Disclosure

Claude (claude-sonnet-4-6) was used to:
- Generate this implementation plan and boilerplate code structure
- Write SCSS styles and Smarty templates
- Review SQL queries for correctness and injection safety

The following was done manually / directed by the developer:
- Architecture decisions (front controller, PDO singleton pattern, many-to-many schema design)
- Business logic review and query optimisation choices
- Docker environment configuration
- Final integration testing
