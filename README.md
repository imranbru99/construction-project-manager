# Oakforge

Open Oakforge when the site in Shanghai needs Construction Project Manager handled beside payroll, vendors, and the week's cash.

![Dashboard of Oakforge](docs/screenshots/dashboard.svg)

Construction Project Manager is the construction desk Oakforge runs in Shanghai, China. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in CNY. Tax is seeded as VAT at 13%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Oakforge
- Admin at `/admin` with a dashboard that counts every book in CNY
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `OAKF-0221`
- Three roles: owner, lead, and floor
- Sample rows that name Oakforge and are not the rows of another app
- Chat on the public site
- China profile: CNY, VAT 13%, timezone Asia/Shanghai, locale zh_CN, address 321 Nanjing Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Oakforge uses Construction Project Manager to keep the day's work in Shanghai: the main record, the people who pay, the money in CNY, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `OAKF-0221`

This copy is seeded for China (CNY, VAT 13%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Oakforge only.

## Books

### Construction Project Manager

Table `b0221_record`.

- **Job code** (`job_code`, string)
- **Client** (`client_name`, string)
- **Started** (`started_on`, date)
- **Location** (`location_name`, string)
- **Window end** (`window_end`, datetime)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Construction Project Manager record 1 · Hana Sato Oakforge · Oakforge · 4239.00
- Construction Project Manager record 2 · Kenji Suzuki Oakforge · Oakforge · 4263.00
- Construction Project Manager record 3 · Mei Sato Oakforge · Oakforge · 4287.00
- Construction Project Manager record 4 · Sora Suzuki Oakforge · Oakforge · 4311.00

### Accounts · Construction Project Manager

Table `b0221_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **City** (`city_name`, string)
- **Channel** (`channel_name`, string)
- **Location** (`location_name`, string)
- **Handler** (`handler_name`, string)

Sample rows already loaded:

- Construction Project Manager party 1 · Minh Sato Oakforge · Oakforge · 4250.00
- Construction Project Manager party 2 · Aya Suzuki Oakforge · Oakforge · 4274.00
- Construction Project Manager party 3 · Wei Sato Oakforge · Oakforge · 4298.00
- Construction Project Manager party 4 · Haruto Suzuki Oakforge · Oakforge · 4322.00

### Money · Oakforge

Table `b0221_cash`.

- **Payer** (`payer_name`, string)
- **Due** (`due_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Construction Project Manager cash 1 · Linh Sato Oakforge · Oakforge · 4261.00
- Construction Project Manager cash 2 · Jiwoo Suzuki Oakforge · Oakforge · 4285.00
- Construction Project Manager cash 3 · An Sato Oakforge · Oakforge · 4309.00
- Construction Project Manager cash 4 · Riku Suzuki Oakforge · Oakforge · 4333.00

### Crew · Shanghai

Table `b0221_crew`.

- **Role title** (`role_title`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Active** (`active_crew`, bool)
- **Overtime ok** (`overtime_ok`, bool)
- **Badge** (`badge_code`, string)
- **Crew note** (`crew_note`, text)

Sample rows already loaded:

- Construction Project Manager crew 1 · Hana Sato Oakforge · Oakforge · 4272.00
- Construction Project Manager crew 2 · Kenji Suzuki Oakforge · Oakforge · 4296.00
- Construction Project Manager crew 3 · Mei Sato Oakforge · Oakforge · 4320.00
- Construction Project Manager crew 4 · Sora Suzuki Oakforge · Oakforge · 4344.00

### Suppliers · Construction Project Manager

Table `b0221_supply`.

- **Item** (`item_name`, string)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Preferred** (`preferred`, bool)
- **Contract until** (`contract_until`, date)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Construction Project Manager supply 1 · Minh Sato Oakforge · Oakforge · 4283.00
- Construction Project Manager supply 2 · Aya Suzuki Oakforge · Oakforge · 4307.00
- Construction Project Manager supply 3 · Wei Sato Oakforge · Oakforge · 4331.00
- Construction Project Manager supply 4 · Haruto Suzuki Oakforge · Oakforge · 4355.00

### Diary · Oakforge

Table `b0221_diary`.

- **Location** (`location_name`, string)
- **Closed** (`closed_flag`, bool)
- **Witness** (`witness_name`, string)
- **Visible to the team** (`public_flag`, bool)
- **Extra note** (`diary_note`, text)
- **Happened** (`happened_on`, date)

Sample rows already loaded:

- Construction Project Manager diary 1 · Linh Sato Oakforge · Oakforge · 4294.00
- Construction Project Manager diary 2 · Jiwoo Suzuki Oakforge · Oakforge · 4318.00
- Construction Project Manager diary 3 · An Sato Oakforge · Oakforge · 4342.00
- Construction Project Manager diary 4 · Riku Suzuki Oakforge · Oakforge · 4366.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Oakforge Owner | admin@example.com | password | Every book, settings, and users |
| Hana Sato Oakforge | manager@construction-project-manager.test | password | Money, crew, and suppliers |
| Kenji Suzuki Oakforge | staff@construction-project-manager.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Construction Project Manager**. The first sample already there is “Construction Project Manager record 1 · Hana Sato Oakforge · Oakforge”.
3. The lead checks **Money · Oakforge** and marks what was paid.
4. Crew changes go on **Crew · Shanghai**. Supplier changes go on **Suppliers · Construction Project Manager**.
5. The day closes with a line on **Diary · Oakforge**.
6. Settings is where the owner changes the logo, the China tax, or the CNY label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Oakforge.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Oakforge uses it for the desk assistant: draft a reply, summarize **Diary · Oakforge**, or turn a construction note into a customer message in the language of China.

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

Oakforge uses it when a CNY document has to print in the script Shanghai actually uses. An invoice prefix `OAKF-0221`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Construction Project Manager stay readable in the local script. A post, a knowledge article, or a record title from **Construction Project Manager** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Oakforge in Shanghai
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this construction desk
- Print a Unicode PDF of a record in CNY
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for China and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

