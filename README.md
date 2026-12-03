# Hearthroom

Hearthroom in Paris: For education in Paris, Hearthroom uses School Backup instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Hearthroom](docs/screenshots/dashboard.svg)

School Backup is the education desk Hearthroom runs in Paris, France. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as TVA at 20%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Hearthroom
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `HEAR-0384`
- Three roles: owner, lead, and floor
- Sample rows that name Hearthroom and are not the rows of another app
- Chat on the public site
- France profile: EUR, TVA 20%, timezone Europe/Paris, locale fr_FR, address 484 Rue de Rivoli
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Hearthroom uses School Backup to keep the day's work in Paris: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, TVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `HEAR-0384`

This copy is seeded for France (EUR, TVA 20%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Hearthroom only.

## Books

### School Backup

Table `b0384_record`.

- **Learner code** (`student_code`, string)
- **Course** (`course_name`, string)
- **Session date** (`session_on`, date)
- **Reference** (`reference_code`, string)
- **Owner** (`owner_name`, string)
- **Source** (`source_name`, string)

Sample rows already loaded:

- School Backup record 1 · Elena Moreau Hearthroom · Hearthroom · 2536.00
- School Backup record 2 · Jonas Costa Hearthroom · Hearthroom · 2560.00
- School Backup record 3 · Ines Moreau Hearthroom · Hearthroom · 2584.00
- School Backup record 4 · Hugo Costa Hearthroom · Hearthroom · 2608.00

### Accounts · School Backup

Table `b0384_party`.

- **Learner** (`learner_name`, string)
- **Guardian** (`guardian_name`, string)
- **Attendance** (`attendance_pct`, int)
- **Active** (`active_student`, bool)
- **Priority** (`priority_band`, select)
- **Channel** (`channel_name`, string)

Sample rows already loaded:

- School Backup party 1 · Greta Moreau Hearthroom · Hearthroom · 2547.00
- School Backup party 2 · Luca Costa Hearthroom · Hearthroom · 2571.00
- School Backup party 3 · Freya Moreau Hearthroom · Hearthroom · 2595.00
- School Backup party 4 · Mateo Costa Hearthroom · Hearthroom · 2619.00

### Money · Hearthroom

Table `b0384_cash`.

- **Reference** (`reference_code`, string)
- **Currency** (`currency_code`, string)
- **Money note** (`money_note`, text)
- **Due** (`due_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- School Backup cash 1 · Clara Moreau Hearthroom · Hearthroom · 2558.00
- School Backup cash 2 · Soren Costa Hearthroom · Hearthroom · 2582.00
- School Backup cash 3 · Petra Moreau Hearthroom · Hearthroom · 2606.00
- School Backup cash 4 · Nolan Costa Hearthroom · Hearthroom · 2630.00

### Crew · Paris

Table `b0384_crew`.

- **Station** (`station_name`, string)
- **Review** (`review_on`, date)
- **Overtime ok** (`overtime_ok`, bool)
- **Crew note** (`crew_note`, text)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hours this week** (`hours_week`, int)

Sample rows already loaded:

- School Backup crew 1 · Elena Moreau Hearthroom · Hearthroom · 2569.00
- School Backup crew 2 · Jonas Costa Hearthroom · Hearthroom · 2593.00
- School Backup crew 3 · Ines Moreau Hearthroom · Hearthroom · 2617.00
- School Backup crew 4 · Hugo Costa Hearthroom · Hearthroom · 2641.00

### Suppliers · School Backup

Table `b0384_supply`.

- **Supplier contact** (`contact_name`, string)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Supply note** (`supply_note`, text)
- **Tax number** (`tax_number`, string)
- **Pack quantity** (`pack_qty`, int)

Sample rows already loaded:

- School Backup supply 1 · Greta Moreau Hearthroom · Hearthroom · 2580.00
- School Backup supply 2 · Luca Costa Hearthroom · Hearthroom · 2604.00
- School Backup supply 3 · Freya Moreau Hearthroom · Hearthroom · 2628.00
- School Backup supply 4 · Mateo Costa Hearthroom · Hearthroom · 2652.00

### Diary · Hearthroom

Table `b0384_diary`.

- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Closed** (`closed_flag`, bool)
- **Cost impact** (`cost_impact`, decimal)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- School Backup diary 1 · Clara Moreau Hearthroom · Hearthroom · 2591.00
- School Backup diary 2 · Soren Costa Hearthroom · Hearthroom · 2615.00
- School Backup diary 3 · Petra Moreau Hearthroom · Hearthroom · 2639.00
- School Backup diary 4 · Nolan Costa Hearthroom · Hearthroom · 2663.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Hearthroom Owner | admin@example.com | password | Every book, settings, and users |
| Elena Moreau Hearthroom | manager@school-backup.test | password | Money, crew, and suppliers |
| Jonas Costa Hearthroom | staff@school-backup.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **School Backup**. The first sample already there is “School Backup record 1 · Elena Moreau Hearthroom · Hearthroom”.
3. The lead checks **Money · Hearthroom** and marks what was paid.
4. Crew changes go on **Crew · Paris**. Supplier changes go on **Suppliers · School Backup**.
5. The day closes with a line on **Diary · Hearthroom**.
6. Settings is where the owner changes the logo, the France tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Hearthroom.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Hearthroom uses it for the desk assistant: draft a reply, summarize **Diary · Hearthroom**, or turn a education note into a customer message in the language of France.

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

Hearthroom uses it when a EUR document has to print in the script Paris actually uses. An invoice prefix `HEAR-0384`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for School Backup stay readable in the local script. A post, a knowledge article, or a record title from **School Backup** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Hearthroom in Paris
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this education desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for France and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

