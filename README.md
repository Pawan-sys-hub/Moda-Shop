# MODA Shop — AI-Powered Fashion E-commerce

A full-stack fashion store built with **Laravel 13 and MySQL**. Customers browse, search and buy clothing and accessories. An **AI shopping assistant** answers questions using real products from the database. Admins manage the catalogue with help from an **AI description writer**.

> Built by **Pawan Pokharel** (BCA) as a portfolio project.

<!-- Screenshots: add images to docs/screenshots/ and uncomment
![Home page](docs/screenshots/home.png)
![AI chat assistant](docs/screenshots/chatbot.png)
![Admin – AI description](docs/screenshots/admin-ai-description.png)
-->

---

## ✨ AI Features

### 1. AI Shopping Assistant (chatbot)
A chat widget on every page. Customers ask in plain English, for example *"bags under Rs 3000"* or *"do you have Cash on Delivery?"*, and get a short answer with **clickable product cards**.

**How it works: 3 steps, and the AI never invents products**

```mermaid
flowchart LR
    A[Customer message] --> B["1. UNDERSTAND<br/>Gemini → JSON filters<br/>{keywords, color, category, max_price}"]
    B --> C["2. SEARCH<br/>Laravel Eloquent query<br/>on the MySQL products table"]
    C --> D["3. REPLY<br/>Gemini writes 1–3 sentences<br/>using ONLY the products found"]
    D --> E[Reply + product cards<br/>from the database]
```

- **Smart fallback:** if the customer asks for a colour that isn't in stock, the search relaxes step by step, and the assistant says honestly: *"We don't have red dresses, but here is the closest match…"*
- **Accurate search:** word-start matching (`REGEXP '\bred'`), so "red" doesn't match "Structu**red**". Out-of-stock items are skipped.
- **Product cards come from MySQL, not from AI text**, so names, prices and links are always real.

### 2. AI Product Description Generator (admin)
A **"✨ Generate with AI"** button on the Add and Edit Product forms. It writes a 50–80 word description from the product's name, category and price.

- **Human in the loop:** the AI only fills the textarea. The admin reviews and edits the text, then saves.
- The prompt adjusts the tone to the price (everyday value vs. premium) and forbids invented facts such as fabric percentages or care labels.
- It asks before replacing text the admin has already written.

### 3. "You May Also Like" Recommendations (deliberately *not* AI)
A simple, explainable scoring system. Calling an AI API on every product page view would be slow and costly, so this uses plain scoring that runs in about 15 ms for free:

| Rule | Points |
|---|---|
| Same category | +3 |
| Each shared word in the name (e.g. both "Chinos") | +3 |
| Price within 25% / 50% | +2 / +1 |
| Featured product | +1 |

The 4 highest scores are shown, and out-of-stock items are excluded.

### Security and reliability of the AI features
| Concern | How it's handled |
|---|---|
| API key exposure | The key lives only in `.env`, which git ignores. All Gemini calls happen **server-side**, so the key never reaches the browser. |
| Prompt injection ("ignore your instructions…") | The AI only produces search filters. Every field is validated and cleaned before it reaches a query, and the database decides what's shown. |
| SQL injection | Eloquent queries with bound parameters, and search words reduced to letters and numbers. |
| XSS | The chat widget inserts text with `textContent`, never `innerHTML`. |
| Abuse and API cost | Rate limits: chatbot 10/min per visitor, description generator 20/min. |
| Unauthorised use | The description endpoint sits inside the `auth` + `role:admin` route group. |
| AI outage | `GeminiService` returns `null` on any error, so the site shows a friendly fallback and never crashes. |

**Key files**

| File | Purpose |
|---|---|
| `app/Services/GeminiService.php` | The single place that talks to the Gemini API (Laravel HTTP client) |
| `app/Http/Controllers/ChatbotController.php` | Chatbot: understand → search → reply |
| `resources/views/components/chatbot.blade.php` | Chat widget (`<x-chatbot />`) |
| `app/Http/Controllers/Admin/ProductController.php` | `generateDescription()` method |
| `resources/views/admin/products/_ai-description-button.blade.php` | "Generate with AI" button, shared by the create and edit forms |
| `app/Services/RecommendationService.php` | "You may also like" scoring |

---

## 🛍️ Store Features

**Customers:** browse by category · search with live suggestions · product pages with sizes · cart · checkout with **Cash on Delivery** or **eSewa** (test mode) · coupon codes · order confirmation and "My Orders" · public order tracking · wishlist · product reviews (admin-moderated) · return requests · saved addresses · blog

**Admin panel:** sales dashboard with a revenue chart · products (with AI descriptions) · categories · orders and status updates · inventory and low-stock alerts · coupons · shipping methods · reviews moderation · returns · blog posts · customers · site settings (banner, store-wide discount)

## 🧰 Tech Stack

| Layer | Technology |
|---|---|
| Backend | PHP 8.3, Laravel 13 (MVC, Eloquent ORM, Blade) |
| Database | MySQL 8 |
| Frontend | Blade templates, Bootstrap 5.3, Bootstrap Icons, vanilla JavaScript |
| AI | Google Gemini API (`gemini-3.5-flash-lite`) via Laravel's HTTP client |
| Payments | eSewa ePay v2 (test environment) with HMAC-SHA256 signature verification |

## 🚀 Setup

**Requirements:** PHP 8.3+, Composer, MySQL 8

```bash
git clone https://github.com/Pawan-sys-hub/Moda-Shop.git
cd Moda-Shop
composer install
cp .env.example .env
php artisan key:generate
```

Create an empty MySQL database, then edit `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=modashop
DB_USERNAME=your_mysql_user
DB_PASSWORD=your_mysql_password

# Free key from https://aistudio.google.com/apikey
GEMINI_API_KEY=your_key_here
GEMINI_MODEL=gemini-3.5-flash-lite
```

Create the tables and sample data, then start the server:

```bash
php artisan migrate --seed     # tables + sample categories, products and an admin user
php artisan storage:link       # makes uploaded product images visible
php artisan serve              # open http://127.0.0.1:8000
```

**Admin login:** the seeder creates `admin@modashop.com`; its password is set in `database/seeders/AdminSeeder.php`. Change it after your first login. The admin panel is at `/admin/dashboard`.

> The site still works without `GEMINI_API_KEY`: the AI features show a friendly "not available" message instead.

## 📐 Diagrams

| Use case | Data flow (DFD) | Network |
|---|---|---|
| ![Use case diagram](public/images/usecase.png) | ![Data flow diagram](public/images/dfd.png) | ![Network diagram](public/images/network-diagram.png) |

## 🗺️ Roadmap
- Stock checks and a database transaction at checkout
- Restore stock when an order is cancelled
- Forgot-password flow and login rate limiting
- Chatbot memory for follow-up questions ("show me cheaper ones")
- Automated feature tests for checkout and the AI endpoints

## License
MIT
