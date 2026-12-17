# Dev Toolbox

[![CI](https://github.com/darhaiderimam/dev-toolbox/actions/workflows/ci.yml/badge.svg)](https://github.com/darhaiderimam/dev-toolbox/actions/workflows/ci.yml)
![PHP](https://img.shields.io/badge/PHP-8.3-777bb4?logo=php&logoColor=white)
![GD](https://img.shields.io/badge/ext--gd-enabled-0f766e)
![Docker](https://img.shields.io/badge/Docker-ready-2496ed?logo=docker&logoColor=white)
![License](https://img.shields.io/badge/license-MIT-green)

A multi-page PHP developer toolbox: string converters, password generator/strength checker, Markdown → HTML, a short quiz, GD image resizing, and a Pomodoro timer.

## Features

- **Converter** — Base64, URL, HTML entities, JSON pretty/minify, MD5/SHA-256, slug, case tools
- **Password tool** — generate passwords and score strength (no cracking)
- **Markdown converter** — headings, lists, emphasis, links, code, blockquotes → escaped HTML
- **Dev quiz** — five questions with instant grading and explanations
- **Image resizer** — upload JPG/PNG/WEBP/GIF and resize with PHP GD
- **Pomodoro** — focus / break timer in the browser
- **Docker Compose**, **PHPUnit**, and **GitHub Actions** CI

## Quick start

```bash
git clone https://github.com/darhaiderimam/dev-toolbox.git
cd dev-toolbox
docker compose up --build
```

Open **http://localhost:8081**

| Page | Path |
|---|---|
| Home | `/` |
| Converter | `/converter` |
| Password | `/password` |
| Markdown | `/markdown` |
| Quiz | `/quiz` |
| Image resizer | `/image` |
| Pomodoro | `/pomodoro` |

> Port **8081** so it can run beside [Form Builder](https://github.com/darhaiderimam/form-builder) on `8080`.

## Architecture

```mermaid
flowchart LR
  A[Browser] --> B[Nginx]
  B --> C[PHP-FPM + GD]
  C --> D[Tool classes]
```

No database. Each tool is a plain PHP class under `src/Tools`, rendered through shared templates.

## Run the tests

```bash
docker compose run --rm app vendor/bin/phpunit
```

Or locally with PHP 8.1+, Composer and the `gd` extension:

```bash
composer install
composer test
```

## Project structure

```
├── public/           Front controller and CSS
├── src/
│   ├── Http/         View renderer
│   └── Tools/        Converter, Password, Markdown, Quiz, ImageResizer
├── templates/        One template per page + layout
├── storage/uploads/  Resized image downloads
├── tests/            PHPUnit tests
├── docker/           Nginx config and PHP Dockerfile
└── .github/workflows CI pipeline
```

## Roadmap

- [ ] JWT / UUID generator page
- [ ] Diff viewer for two text panes
- [ ] Persist quiz high scores locally
- [ ] Batch image resize

## License

MIT
