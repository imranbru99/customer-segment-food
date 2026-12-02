# Fabledesk

Customer Segment Food at Fabledesk is how a Penang kitchen opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Fabledesk](docs/screenshots/dashboard.svg)

Customer Segment Food is the restaurant desk Fabledesk runs in Penang, Malaysia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in MYR. Tax is seeded as SST at 8%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Fabledesk
- Admin at `/admin` with a dashboard that counts every book in MYR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `FABL-0132`
- Three roles: owner, lead, and floor
- Sample rows that name Fabledesk and are not the rows of another app
- Chat on the public site
- Malaysia profile: MYR, SST 8%, timezone Asia/Kuala_Lumpur, locale en_MY, address 232 George Town
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Fabledesk uses Customer Segment Food to keep the day's work in Penang: the main record, the people who pay, the money in MYR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, SST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `FABL-0132`

This copy is seeded for Malaysia (MYR, SST 8%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Fabledesk only.

## Books

### Customer Segment Food

Table `b0132_record`.

- **Ticket** (`ticket_no`, string)
- **Table** (`table_code`, string)
- **Covers** (`cover_count`, int)
- **Window end** (`window_end`, datetime)
- **Balance** (`balance_due`, decimal)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Customer Segment Food record 1 · Hana Nguyen Fabledesk · Fabledesk · 2548.00
- Customer Segment Food record 2 · Kenji Tran Fabledesk · Fabledesk · 2572.00
- Customer Segment Food record 3 · Mei Nguyen Fabledesk · Fabledesk · 2596.00
- Customer Segment Food record 4 · Sora Tran Fabledesk · Fabledesk · 2620.00

### Accounts · Customer Segment Food

Table `b0132_party`.

- **Guest** (`guest_name`, string)
- **Favourite dish** (`favourite_dish`, string)
- **Usual covers** (`cover_count`, int)
- **Account** (`account_name`, string)
- **Reference** (`reference_code`, string)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Customer Segment Food party 1 · Minh Nguyen Fabledesk · Fabledesk · 2559.00
- Customer Segment Food party 2 · Aya Tran Fabledesk · Fabledesk · 2583.00
- Customer Segment Food party 3 · Wei Nguyen Fabledesk · Fabledesk · 2607.00
- Customer Segment Food party 4 · Haruto Tran Fabledesk · Fabledesk · 2631.00

### Money · Fabledesk

Table `b0132_cash`.

- **Money record** (`money_title`, string)
- **Net** (`net_amount`, decimal)
- **Money state** (`money_state`, select)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Customer Segment Food cash 1 · Linh Nguyen Fabledesk · Fabledesk · 2570.00
- Customer Segment Food cash 2 · Jiwoo Tran Fabledesk · Fabledesk · 2594.00
- Customer Segment Food cash 3 · An Nguyen Fabledesk · Fabledesk · 2618.00
- Customer Segment Food cash 4 · Riku Tran Fabledesk · Fabledesk · 2642.00

### Crew · Penang

Table `b0132_crew`.

- **Person** (`crew_name`, string)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)
- **Overtime ok** (`overtime_ok`, bool)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Customer Segment Food crew 1 · Hana Nguyen Fabledesk · Fabledesk · 2581.00
- Customer Segment Food crew 2 · Kenji Tran Fabledesk · Fabledesk · 2605.00
- Customer Segment Food crew 3 · Mei Nguyen Fabledesk · Fabledesk · 2629.00
- Customer Segment Food crew 4 · Sora Tran Fabledesk · Fabledesk · 2653.00

### Suppliers · Customer Segment Food

Table `b0132_supply`.

- **Supplier** (`supplier_name`, string)
- **Next delivery** (`next_delivery`, date)
- **Preferred** (`preferred`, bool)
- **Supplier contact** (`contact_name`, string)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)

Sample rows already loaded:

- Customer Segment Food supply 1 · Minh Nguyen Fabledesk · Fabledesk · 2592.00
- Customer Segment Food supply 2 · Aya Tran Fabledesk · Fabledesk · 2616.00
- Customer Segment Food supply 3 · Wei Nguyen Fabledesk · Fabledesk · 2640.00
- Customer Segment Food supply 4 · Haruto Tran Fabledesk · Fabledesk · 2664.00

### Diary · Fabledesk

Table `b0132_diary`.

- **Entry** (`entry_title`, string)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)
- **Witness** (`witness_name`, string)
- **Minutes** (`minutes_spent`, int)
- **Cost impact** (`cost_impact`, decimal)

Sample rows already loaded:

- Customer Segment Food diary 1 · Linh Nguyen Fabledesk · Fabledesk · 2603.00
- Customer Segment Food diary 2 · Jiwoo Tran Fabledesk · Fabledesk · 2627.00
- Customer Segment Food diary 3 · An Nguyen Fabledesk · Fabledesk · 2651.00
- Customer Segment Food diary 4 · Riku Tran Fabledesk · Fabledesk · 2675.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Fabledesk Owner | admin@example.com | password | Every book, settings, and users |
| Hana Nguyen Fabledesk | manager@customer-segment-food.test | password | Money, crew, and suppliers |
| Kenji Tran Fabledesk | staff@customer-segment-food.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Customer Segment Food**. The first sample already there is “Customer Segment Food record 1 · Hana Nguyen Fabledesk · Fabledesk”.
3. The lead checks **Money · Fabledesk** and marks what was paid.
4. Crew changes go on **Crew · Penang**. Supplier changes go on **Suppliers · Customer Segment Food**.
5. The day closes with a line on **Diary · Fabledesk**.
6. Settings is where the owner changes the logo, the Malaysia tax, or the MYR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Fabledesk.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Fabledesk uses it for the desk assistant: draft a reply, summarize **Diary · Fabledesk**, or turn a restaurant note into a customer message in the language of Malaysia.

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

Fabledesk uses it when a MYR document has to print in the script Penang actually uses. An invoice prefix `FABL-0132`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Customer Segment Food stay readable in the local script. A post, a knowledge article, or a record title from **Customer Segment Food** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Fabledesk in Penang
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this restaurant desk
- Print a Unicode PDF of a record in MYR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Malaysia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

