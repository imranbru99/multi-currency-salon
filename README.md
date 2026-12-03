# Oakloft

Multi Currency Salon is the operating desk Oakloft uses in Lagos for salon and wellness work: customers, stock, money, and the people on the salon.

![Dashboard of Oakloft](docs/screenshots/dashboard.svg)

Multi Currency Salon is the salon and wellness desk Oakloft runs in Lagos, Nigeria. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in NGN. Tax is seeded as VAT at 7.5%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Oakloft
- Admin at `/admin` with a dashboard that counts every book in NGN
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `OAKL-0721`
- Three roles: owner, lead, and floor
- Sample rows that name Oakloft and are not the rows of another app
- Chat on the public site
- Nigeria profile: NGN, VAT 7.5%, timezone Africa/Lagos, locale en_NG, address 821 Adeola Odeku
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Oakloft uses Multi Currency Salon to keep the day's work in Lagos: the main record, the people who pay, the money in NGN, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `OAKL-0721`

This copy is seeded for Nigeria (NGN, VAT 7.5%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Oakloft only.

## Books

### Multi Currency Salon

Table `b0721_record`.

- **Service** (`service_name`, string)
- **Stylist** (`stylist_name`, string)
- **Retail added** (`retail_added`, bool)
- **Priority** (`priority_band`, select)
- **External reference** (`external_ref`, string)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Multi Currency Salon record 1 · Amara Okeke Oakloft · Oakloft · 4139.00
- Multi Currency Salon record 2 · Chika Mwangi Oakloft · Oakloft · 4163.00
- Multi Currency Salon record 3 · Kwame Okeke Oakloft · Oakloft · 4187.00
- Multi Currency Salon record 4 · Amina Mwangi Oakloft · Oakloft · 4211.00

### Accounts · Multi Currency Salon

Table `b0721_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Opened** (`opened_on`, date)
- **Amount** (`money_amount`, decimal)
- **Window end** (`window_end`, datetime)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Multi Currency Salon party 1 · Jelani Okeke Oakloft · Oakloft · 4150.00
- Multi Currency Salon party 2 · Zuri Mwangi Oakloft · Oakloft · 4174.00
- Multi Currency Salon party 3 · Kofi Okeke Oakloft · Oakloft · 4198.00
- Multi Currency Salon party 4 · Ayo Mwangi Oakloft · Oakloft · 4222.00

### Money · Oakloft

Table `b0721_cash`.

- **Payer** (`payer_name`, string)
- **Net** (`net_amount`, decimal)
- **Money state** (`money_state`, select)
- **Chase on** (`chase_on`, date)
- **Currency** (`currency_code`, string)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Multi Currency Salon cash 1 · Imani Okeke Oakloft · Oakloft · 4161.00
- Multi Currency Salon cash 2 · Thabo Mwangi Oakloft · Oakloft · 4185.00
- Multi Currency Salon cash 3 · Nia Okeke Oakloft · Oakloft · 4209.00
- Multi Currency Salon cash 4 · Sefu Mwangi Oakloft · Oakloft · 4233.00

### Crew · Lagos

Table `b0721_crew`.

- **Role title** (`role_title`, string)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)
- **Badge** (`badge_code`, string)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Multi Currency Salon crew 1 · Amara Okeke Oakloft · Oakloft · 4172.00
- Multi Currency Salon crew 2 · Chika Mwangi Oakloft · Oakloft · 4196.00
- Multi Currency Salon crew 3 · Kwame Okeke Oakloft · Oakloft · 4220.00
- Multi Currency Salon crew 4 · Amina Mwangi Oakloft · Oakloft · 4244.00

### Suppliers · Multi Currency Salon

Table `b0721_supply`.

- **Item** (`item_name`, string)
- **Next delivery** (`next_delivery`, date)
- **Preferred** (`preferred`, bool)
- **Supplier contact** (`contact_name`, string)
- **Minimum order** (`min_order`, int)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Multi Currency Salon supply 1 · Jelani Okeke Oakloft · Oakloft · 4183.00
- Multi Currency Salon supply 2 · Zuri Mwangi Oakloft · Oakloft · 4207.00
- Multi Currency Salon supply 3 · Kofi Okeke Oakloft · Oakloft · 4231.00
- Multi Currency Salon supply 4 · Ayo Mwangi Oakloft · Oakloft · 4255.00

### Diary · Oakloft

Table `b0721_diary`.

- **Witness** (`witness_name`, string)
- **Minutes** (`minutes_spent`, int)
- **Extra note** (`diary_note`, text)
- **Happened** (`happened_on`, date)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)

Sample rows already loaded:

- Multi Currency Salon diary 1 · Imani Okeke Oakloft · Oakloft · 4194.00
- Multi Currency Salon diary 2 · Thabo Mwangi Oakloft · Oakloft · 4218.00
- Multi Currency Salon diary 3 · Nia Okeke Oakloft · Oakloft · 4242.00
- Multi Currency Salon diary 4 · Sefu Mwangi Oakloft · Oakloft · 4266.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Oakloft Owner | admin@example.com | password | Every book, settings, and users |
| Amara Okeke Oakloft | manager@multi-currency-salon.test | password | Money, crew, and suppliers |
| Chika Mwangi Oakloft | staff@multi-currency-salon.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Multi Currency Salon**. The first sample already there is “Multi Currency Salon record 1 · Amara Okeke Oakloft · Oakloft”.
3. The lead checks **Money · Oakloft** and marks what was paid.
4. Crew changes go on **Crew · Lagos**. Supplier changes go on **Suppliers · Multi Currency Salon**.
5. The day closes with a line on **Diary · Oakloft**.
6. Settings is where the owner changes the logo, the Nigeria tax, or the NGN label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Oakloft.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Oakloft uses it for the desk assistant: draft a reply, summarize **Diary · Oakloft**, or turn a salon and wellness note into a customer message in the language of Nigeria.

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

Oakloft uses it when a NGN document has to print in the script Lagos actually uses. An invoice prefix `OAKL-0721`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Multi Currency Salon stay readable in the local script. A post, a knowledge article, or a record title from **Multi Currency Salon** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Oakloft in Lagos
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this salon and wellness desk
- Print a Unicode PDF of a record in NGN
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Nigeria and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

