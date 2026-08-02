<p align="center">
  <img src=".github/readme/logo.webp" width="360" alt="AK BULUT logo">
</p>

<h1 align="center">Akbulut — ES Ak Bulut</h1>

<p align="center">
  Corporate website for <strong>AK BULUT</strong>, a Turkmenistan-based manufacturer of gypsum board (plasterboard),
  <strong>BoardLine</strong> A1/EAC-rated facade panels, and suspended ceiling systems (vinyl, lay-in, clip-in),
  exporting to Kazakhstan, Uzbekistan, and Central Asia. EAC &amp; ISO 9001 certified, wholesale supply direct from the factory.
</p>

<p align="center">
  <a href="https://akbulut.info">akbulut.info</a> ·
  <a href="https://akbulut.com.tm">akbulut.com.tm</a>
</p>

<p align="center">
  <img src=".github/readme/hero.webp" width="100%" alt="Suspended ceiling installation by Akbulut">
</p>

## About the project

This repository is the Laravel application behind akbulut.info: a public marketing/catalog site plus an admin
back office for managing content. Alongside the core building-materials business, it also runs a side project — a
public pedigree registry for Akhal-Teke horses (`/horses`), each with its own QR-linked profile page.

## Features

- **Multi-language storefront** — Turkmen, Russian, and English (`laravellocalization`), with per-locale product
  names, categories, and page copy.
- **Product catalog** — categories, products, image galleries, and category/product sliders managed from the admin.
- **BoardLine, Ceilings & Projects** — dedicated landing pages for each product line and a project showcase.
- **Distributor / Boardline / Downloads pages** — B2B-facing pages with spec sheets and distributor info.
- **Admin panel** — Blade-based CRUD for products, categories, news, galleries, sliders, about/privacy content, and
  contact-form submissions, with a file manager (`laravel-filemanager` + Spatie Media Library) for uploads.
- **Horse registry** — a public catalog of Akhal-Teke horses with individual QR-code profile pages
  (`/horse/{id}`) and a kiosk-style "ekran" showcase mode.
- **REST API** (`routes/api.php`) consumed by a companion mobile app, with `Accept-Language`-based localization
  middleware for `tk`/`ru`/`en`.
- **SEO** — dynamic `sitemap.xml`, `llms.txt`, per-page Open Graph/Twitter meta, and structured page titles.

## Tech stack

- **Backend:** Laravel 10, PHP 8.x
- **Frontend:** Blade templates, Bootstrap, Vite, Sass
- **Media:** Spatie Media Library, Laravel File Manager
- **Auth/API:** Laravel Sanctum
- **i18n:** mcamara/laravel-localization

## Getting started

```bash
composer install
npm install && npm run build
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

## License

Proprietary — all rights reserved by AK BULUT.
