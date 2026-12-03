# Ivoryline

Open Ivoryline when the fleet in Dubai needs Transport Backup handled beside payroll, vendors, and the week's cash.

![Dashboard of Ivoryline](docs/screenshots/dashboard.svg)

Transport Backup is the transport desk Ivoryline runs in Dubai, United Arab Emirates. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in AED. Tax is seeded as VAT at 5%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Ivoryline
- Admin at `/admin` with a dashboard that counts every book in AED
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `IVOR-0485`
- Three roles: owner, lead, and floor
- Sample rows that name Ivoryline and are not the rows of another app
- Chat on the public site
- United Arab Emirates profile: AED, VAT 5%, timezone Asia/Dubai, locale en_AE, address 585 Sheikh Zayed Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Ivoryline uses Transport Backup to keep the day's work in Dubai: the main record, the people who pay, the money in AED, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `IVOR-0485`

This copy is seeded for United Arab Emirates (AED, VAT 5%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Ivoryline only.

## Books

### Transport Backup

Table `b0485_record`.

- **Unit** (`unit_code`, string)
- **Plate** (`plate_no`, string)
- **Delivered** (`delivered`, bool)
- **Opened** (`opened_on`, date)
- **Amount** (`money_amount`, decimal)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Transport Backup record 1 · Omar Mansour Ivoryline · Ivoryline · 4455.00
- Transport Backup record 2 · Layla Saleh Ivoryline · Ivoryline · 4479.00
- Transport Backup record 3 · Hassan Mansour Ivoryline · Ivoryline · 4503.00
- Transport Backup record 4 · Yara Saleh Ivoryline · Ivoryline · 4527.00

### Accounts · Transport Backup

Table `b0485_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Credit ok** (`credit_ok`, bool)
- **Due** (`due_on`, date)
- **Handler** (`handler_name`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Transport Backup party 1 · Karim Mansour Ivoryline · Ivoryline · 4466.00
- Transport Backup party 2 · Hiba Saleh Ivoryline · Ivoryline · 4490.00
- Transport Backup party 3 · Samir Mansour Ivoryline · Ivoryline · 4514.00
- Transport Backup party 4 · Dina Saleh Ivoryline · Ivoryline · 4538.00

### Money · Ivoryline

Table `b0485_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Due** (`due_on`, date)
- **Reference** (`reference_code`, string)
- **Currency** (`currency_code`, string)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Transport Backup cash 1 · Rashid Mansour Ivoryline · Ivoryline · 4477.00
- Transport Backup cash 2 · Salma Saleh Ivoryline · Ivoryline · 4501.00
- Transport Backup cash 3 · Farid Mansour Ivoryline · Ivoryline · 4525.00
- Transport Backup cash 4 · Amira Saleh Ivoryline · Ivoryline · 4549.00

### Crew · Dubai

Table `b0485_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Phone** (`phone_no`, string)
- **Active** (`active_crew`, bool)
- **Crew note** (`crew_note`, text)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Transport Backup crew 1 · Omar Mansour Ivoryline · Ivoryline · 4488.00
- Transport Backup crew 2 · Layla Saleh Ivoryline · Ivoryline · 4512.00
- Transport Backup crew 3 · Hassan Mansour Ivoryline · Ivoryline · 4536.00
- Transport Backup crew 4 · Yara Saleh Ivoryline · Ivoryline · 4560.00

### Suppliers · Transport Backup

Table `b0485_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Lead days** (`lead_days`, int)
- **Supplier contact** (`contact_name`, string)
- **Contract until** (`contract_until`, date)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Transport Backup supply 1 · Karim Mansour Ivoryline · Ivoryline · 4499.00
- Transport Backup supply 2 · Hiba Saleh Ivoryline · Ivoryline · 4523.00
- Transport Backup supply 3 · Samir Mansour Ivoryline · Ivoryline · 4547.00
- Transport Backup supply 4 · Dina Saleh Ivoryline · Ivoryline · 4571.00

### Diary · Ivoryline

Table `b0485_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)
- **Witness** (`witness_name`, string)
- **File reference** (`attachment_ref`, string)

Sample rows already loaded:

- Transport Backup diary 1 · Rashid Mansour Ivoryline · Ivoryline · 4510.00
- Transport Backup diary 2 · Salma Saleh Ivoryline · Ivoryline · 4534.00
- Transport Backup diary 3 · Farid Mansour Ivoryline · Ivoryline · 4558.00
- Transport Backup diary 4 · Amira Saleh Ivoryline · Ivoryline · 4582.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Ivoryline Owner | admin@example.com | password | Every book, settings, and users |
| Omar Mansour Ivoryline | manager@transport-backup.test | password | Money, crew, and suppliers |
| Layla Saleh Ivoryline | staff@transport-backup.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Transport Backup**. The first sample already there is “Transport Backup record 1 · Omar Mansour Ivoryline · Ivoryline”.
3. The lead checks **Money · Ivoryline** and marks what was paid.
4. Crew changes go on **Crew · Dubai**. Supplier changes go on **Suppliers · Transport Backup**.
5. The day closes with a line on **Diary · Ivoryline**.
6. Settings is where the owner changes the logo, the United Arab Emirates tax, or the AED label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Ivoryline.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Ivoryline uses it for the desk assistant: draft a reply, summarize **Diary · Ivoryline**, or turn a transport note into a customer message in the language of United Arab Emirates.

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

Ivoryline uses it when a AED document has to print in the script Dubai actually uses. An invoice prefix `IVOR-0485`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Transport Backup stay readable in the local script. A post, a knowledge article, or a record title from **Transport Backup** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Ivoryline in Dubai
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this transport desk
- Print a Unicode PDF of a record in AED
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for United Arab Emirates and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

