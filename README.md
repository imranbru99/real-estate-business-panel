# Yarrowtable

In Busan, Yarrowtable runs Real Estate Business Panel as the daily book of the portfolio, from the first quote to the paid invoice.

![Dashboard of Yarrowtable](docs/screenshots/dashboard.svg)

Real Estate Business Panel is the real estate desk Yarrowtable runs in Busan, South Korea. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in KRW. Tax is seeded as VAT at 10%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Yarrowtable
- Admin at `/admin` with a dashboard that counts every book in KRW
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `YARR-0450`
- Three roles: owner, lead, and floor
- Sample rows that name Yarrowtable and are not the rows of another app
- Chat on the public site
- South Korea profile: KRW, VAT 10%, timezone Asia/Seoul, locale ko_KR, address 550 Haeundae Beach Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Yarrowtable uses Real Estate Business Panel to keep the day's work in Busan: the main record, the people who pay, the money in KRW, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `YARR-0450`

This copy is seeded for South Korea (KRW, VAT 10%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Yarrowtable only.

## Books

### Real Estate Business Panel

Table `b0450_record`.

- **Property** (`property_code`, string)
- **Address** (`address_line`, string)
- **Agent** (`agent_name`, string)
- **Condition** (`condition_note`, text)
- **Source** (`source_name`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Real Estate Business Panel record 1 · Hana Pham Yarrowtable · Yarrowtable · 3790.00
- Real Estate Business Panel record 2 · Kenji Tan Yarrowtable · Yarrowtable · 3814.00
- Real Estate Business Panel record 3 · Mei Pham Yarrowtable · Yarrowtable · 3838.00
- Real Estate Business Panel record 4 · Sora Tan Yarrowtable · Yarrowtable · 3862.00

### Accounts · Real Estate Business Panel

Table `b0450_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Credit ok** (`credit_ok`, bool)
- **Account note** (`account_note`, text)
- **Amount** (`money_amount`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Real Estate Business Panel party 1 · Minh Pham Yarrowtable · Yarrowtable · 3801.00
- Real Estate Business Panel party 2 · Aya Tan Yarrowtable · Yarrowtable · 3825.00
- Real Estate Business Panel party 3 · Wei Pham Yarrowtable · Yarrowtable · 3849.00
- Real Estate Business Panel party 4 · Haruto Tan Yarrowtable · Yarrowtable · 3873.00

### Money · Yarrowtable

Table `b0450_cash`.

- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Money note** (`money_note`, text)
- **Paid** (`paid_amount`, decimal)
- **Money state** (`money_state`, select)
- **Chase on** (`chase_on`, date)

Sample rows already loaded:

- Real Estate Business Panel cash 1 · Linh Pham Yarrowtable · Yarrowtable · 3812.00
- Real Estate Business Panel cash 2 · Jiwoo Tan Yarrowtable · Yarrowtable · 3836.00
- Real Estate Business Panel cash 3 · An Pham Yarrowtable · Yarrowtable · 3860.00
- Real Estate Business Panel cash 4 · Riku Tan Yarrowtable · Yarrowtable · 3884.00

### Crew · Busan

Table `b0450_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hired** (`hired_on`, date)
- **Crew note** (`crew_note`, text)

Sample rows already loaded:

- Real Estate Business Panel crew 1 · Hana Pham Yarrowtable · Yarrowtable · 3823.00
- Real Estate Business Panel crew 2 · Kenji Tan Yarrowtable · Yarrowtable · 3847.00
- Real Estate Business Panel crew 3 · Mei Pham Yarrowtable · Yarrowtable · 3871.00
- Real Estate Business Panel crew 4 · Sora Tan Yarrowtable · Yarrowtable · 3895.00

### Suppliers · Real Estate Business Panel

Table `b0450_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Lead days** (`lead_days`, int)
- **Minimum order** (`min_order`, int)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Real Estate Business Panel supply 1 · Minh Pham Yarrowtable · Yarrowtable · 3834.00
- Real Estate Business Panel supply 2 · Aya Tan Yarrowtable · Yarrowtable · 3858.00
- Real Estate Business Panel supply 3 · Wei Pham Yarrowtable · Yarrowtable · 3882.00
- Real Estate Business Panel supply 4 · Haruto Tan Yarrowtable · Yarrowtable · 3906.00

### Diary · Yarrowtable

Table `b0450_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)
- **Minutes** (`minutes_spent`, int)
- **Visible to the team** (`public_flag`, bool)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Real Estate Business Panel diary 1 · Linh Pham Yarrowtable · Yarrowtable · 3845.00
- Real Estate Business Panel diary 2 · Jiwoo Tan Yarrowtable · Yarrowtable · 3869.00
- Real Estate Business Panel diary 3 · An Pham Yarrowtable · Yarrowtable · 3893.00
- Real Estate Business Panel diary 4 · Riku Tan Yarrowtable · Yarrowtable · 3917.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Yarrowtable Owner | admin@example.com | password | Every book, settings, and users |
| Hana Pham Yarrowtable | manager@real-estate-business-panel.test | password | Money, crew, and suppliers |
| Kenji Tan Yarrowtable | staff@real-estate-business-panel.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Real Estate Business Panel**. The first sample already there is “Real Estate Business Panel record 1 · Hana Pham Yarrowtable · Yarrowtable”.
3. The lead checks **Money · Yarrowtable** and marks what was paid.
4. Crew changes go on **Crew · Busan**. Supplier changes go on **Suppliers · Real Estate Business Panel**.
5. The day closes with a line on **Diary · Yarrowtable**.
6. Settings is where the owner changes the logo, the South Korea tax, or the KRW label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Yarrowtable.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Yarrowtable uses it for the desk assistant: draft a reply, summarize **Diary · Yarrowtable**, or turn a real estate note into a customer message in the language of South Korea.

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

Yarrowtable uses it when a KRW document has to print in the script Busan actually uses. An invoice prefix `YARR-0450`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Real Estate Business Panel stay readable in the local script. A post, a knowledge article, or a record title from **Real Estate Business Panel** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Yarrowtable in Busan
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this real estate desk
- Print a Unicode PDF of a record in KRW
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for South Korea and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

