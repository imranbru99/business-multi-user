# Quarrypoint

Quarrypoint's Business Multi User is the local business record: a customer, a job, a price, and the person who did the work.

![Dashboard of Quarrypoint](docs/screenshots/dashboard.svg)

Business Multi User is the local business desk Quarrypoint runs in Warsaw, Poland. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in PLN. Tax is seeded as VAT at 23%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Quarrypoint
- Admin at `/admin` with a dashboard that counts every book in PLN
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `QUAR-0943`
- Three roles: owner, lead, and floor
- Sample rows that name Quarrypoint and are not the rows of another app
- Chat on the public site
- Poland profile: PLN, VAT 23%, timezone Europe/Warsaw, locale pl_PL, address 1043 Nowy Swiat
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Quarrypoint uses Business Multi User to keep the day's work in Warsaw: the main record, the people who pay, the money in PLN, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `QUAR-0943`

This copy is seeded for Poland (PLN, VAT 23%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Quarrypoint only.

## Books

### Business Multi User

Table `b0943_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Due** (`due_on`, date)
- **Finished** (`finished`, bool)
- **Owner** (`owner_name`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Business Multi User record 1 · Elena Keller Quarrypoint · Quarrypoint · 3557.00
- Business Multi User record 2 · Jonas Lind Quarrypoint · Quarrypoint · 3581.00
- Business Multi User record 3 · Ines Keller Quarrypoint · Quarrypoint · 3605.00
- Business Multi User record 4 · Hugo Lind Quarrypoint · Quarrypoint · 3629.00

### Accounts · Business Multi User

Table `b0943_party`.

- **Account** (`account_name`, string)
- **Phone** (`phone_no`, string)
- **City** (`city_name`, string)
- **Owner** (`owner_name`, string)
- **Approved** (`approved_flag`, bool)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Business Multi User party 1 · Greta Keller Quarrypoint · Quarrypoint · 3568.00
- Business Multi User party 2 · Luca Lind Quarrypoint · Quarrypoint · 3592.00
- Business Multi User party 3 · Freya Keller Quarrypoint · Quarrypoint · 3616.00
- Business Multi User party 4 · Mateo Lind Quarrypoint · Quarrypoint · 3640.00

### Money · Quarrypoint

Table `b0943_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Reference** (`reference_code`, string)
- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)

Sample rows already loaded:

- Business Multi User cash 1 · Clara Keller Quarrypoint · Quarrypoint · 3579.00
- Business Multi User cash 2 · Soren Lind Quarrypoint · Quarrypoint · 3603.00
- Business Multi User cash 3 · Petra Keller Quarrypoint · Quarrypoint · 3627.00
- Business Multi User cash 4 · Nolan Lind Quarrypoint · Quarrypoint · 3651.00

### Crew · Warsaw

Table `b0943_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)
- **Crew note** (`crew_note`, text)

Sample rows already loaded:

- Business Multi User crew 1 · Elena Keller Quarrypoint · Quarrypoint · 3590.00
- Business Multi User crew 2 · Jonas Lind Quarrypoint · Quarrypoint · 3614.00
- Business Multi User crew 3 · Ines Keller Quarrypoint · Quarrypoint · 3638.00
- Business Multi User crew 4 · Hugo Lind Quarrypoint · Quarrypoint · 3662.00

### Suppliers · Business Multi User

Table `b0943_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Preferred** (`preferred`, bool)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Business Multi User supply 1 · Greta Keller Quarrypoint · Quarrypoint · 3601.00
- Business Multi User supply 2 · Luca Lind Quarrypoint · Quarrypoint · 3625.00
- Business Multi User supply 3 · Freya Keller Quarrypoint · Quarrypoint · 3649.00
- Business Multi User supply 4 · Mateo Lind Quarrypoint · Quarrypoint · 3673.00

### Diary · Quarrypoint

Table `b0943_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **Location** (`location_name`, string)
- **File reference** (`attachment_ref`, string)
- **Minutes** (`minutes_spent`, int)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Business Multi User diary 1 · Clara Keller Quarrypoint · Quarrypoint · 3612.00
- Business Multi User diary 2 · Soren Lind Quarrypoint · Quarrypoint · 3636.00
- Business Multi User diary 3 · Petra Keller Quarrypoint · Quarrypoint · 3660.00
- Business Multi User diary 4 · Nolan Lind Quarrypoint · Quarrypoint · 3684.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Quarrypoint Owner | admin@example.com | password | Every book, settings, and users |
| Elena Keller Quarrypoint | manager@business-multi-user.test | password | Money, crew, and suppliers |
| Jonas Lind Quarrypoint | staff@business-multi-user.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Business Multi User**. The first sample already there is “Business Multi User record 1 · Elena Keller Quarrypoint · Quarrypoint”.
3. The lead checks **Money · Quarrypoint** and marks what was paid.
4. Crew changes go on **Crew · Warsaw**. Supplier changes go on **Suppliers · Business Multi User**.
5. The day closes with a line on **Diary · Quarrypoint**.
6. Settings is where the owner changes the logo, the Poland tax, or the PLN label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Quarrypoint.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Quarrypoint uses it for the desk assistant: draft a reply, summarize **Diary · Quarrypoint**, or turn a local business note into a customer message in the language of Poland.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Quarrypoint uses it when a PLN document has to print in the script Warsaw actually uses. An invoice prefix `QUAR-0943`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Business Multi User stay readable in the local script. A post, a knowledge article, or a record title from **Business Multi User** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Quarrypoint in Warsaw
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in PLN
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Poland and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

