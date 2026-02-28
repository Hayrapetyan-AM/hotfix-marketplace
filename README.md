# Marketplace – Ready-made Web Projects

A production-ready Laravel marketplace where you can sell ready-made web projects. Users browse projects, view live previews, purchase licenses via Stripe, and get instant download access.

## Tech stack

- **Backend:** Laravel 11, PHP 8.2+
- **Frontend:** Blade, Tailwind CSS, Alpine.js
- **Database:** MySQL
- **Payments:** Stripe (Checkout Sessions, Webhooks)
- **Auth:** Laravel Breeze (registration, login, email verification, password reset)

## Features

- **Public marketplace:** Homepage, project listing with filters (category, price, tech stack, search), pagination
- **Project detail:** Title, description, key features, tech stack, screenshots gallery, demo video, live preview iframe, pricing, FAQ, testimonials
- **Stripe:** Checkout Session creation, webhook handling, payment verification, orders and licenses
- **User area:** Dashboard with purchased projects, download access
- **Admin panel:** CRUD projects, categories, view orders/users, analytics dashboard
- **Security:** CSRF, validation, rate limiting, secure Stripe usage
- **UI:** Dark mode, responsive, gradients, animations

## Requirements

- PHP 8.2+
- Composer
- Node.js & npm (for Vite/Tailwind)
- MySQL 8+

## Installation

1. **Clone and install PHP dependencies**
   ```bash
   cd marketplace
   composer install
   ```

2. **Environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Configure `.env` with your MySQL database and Stripe keys (see [Stripe setup](#stripe-setup) below).

3. **Database**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```
   Seeder creates an admin user: `admin@example.com` (use your password from registration or set in factory).

4. **Storage link** (for project thumbnails and downloads)
   ```bash
   php artisan storage:link
   ```

5. **Frontend**
   ```bash
   npm install
   npm run build
   ```
   For development: `npm run dev`

6. **Run the app**
   ```bash
   php artisan serve
   ```
   Visit `http://localhost:8000`. Register a user; to access admin, set that user’s `role` to `admin` in the database or log in as `admin@example.com` after changing its password.

## Stripe setup

### 1. Create a Stripe account

- Sign up at [stripe.com](https://stripe.com).
- Use **Test mode** (toggle in Dashboard) for development.

### 2. Get API keys

- **Developers → API keys**
- Copy **Publishable key** and **Secret key**.

### 3. Configure `.env`

```env
STRIPE_KEY=pk_test_xxxxx
STRIPE_SECRET=sk_test_xxxxx
STRIPE_WEBHOOK_SECRET=whsec_xxxxx
STRIPE_CURRENCY=usd
```

- `STRIPE_KEY`: Publishable key (used in frontend if you add Stripe.js later).
- `STRIPE_SECRET`: Secret key (used by the backend; never expose it).
- `STRIPE_WEBHOOK_SECRET`: From step 4 below.
- `STRIPE_CURRENCY`: Default currency for Checkout (e.g. `usd`).

### 4. Webhook (payment confirmation)

So the app can confirm payments even if the user closes the browser:

1. **Developers → Webhooks → Add endpoint**
2. **Endpoint URL:**  
   `https://your-domain.com/api/stripe/webhook`  
   (Replace with your real URL; for local testing use a tunnel like Stripe CLI or ngrok.)
3. **Events to send:** select `checkout.session.completed`.
4. After creating the endpoint, open it and reveal **Signing secret**.
5. Put that value in `.env` as `STRIPE_WEBHOOK_SECRET=whsec_xxxxx`.

### 5. Local testing with Stripe CLI (optional)

```bash
stripe listen --forward-to localhost:8000/api/stripe/webhook
```

Use the webhook signing secret printed by the CLI as `STRIPE_WEBHOOK_SECRET` in `.env` for local testing.

### 6. What the app does with Stripe

- **Checkout:** When a user clicks “Purchase”, the app creates a Stripe **Checkout Session** (one-time payment) and redirects to Stripe’s hosted page.
- **Success:** After payment, Stripe redirects to `/checkout/success?session_id=...`. The app verifies the session and fulfils the order (creates license, allows download).
- **Webhook:** The app also handles `checkout.session.completed` so payment is fulfilled even if the user never returns to the success URL (idempotent).

You only need the keys and webhook secret above; no Stripe.js or card UI is required for this flow.

## Default admin user

After `php artisan db:seed`, an admin user is created with:

- **Email:** `admin@example.com`
- **Password:** `password` (change after first login)

Change this password after first login. You can also create a normal user and set `role` to `admin` in the `users` table.

## Project structure (high level)

- **Enums:** `App\Enums` (UserRole, OrderStatus, TransactionStatus, LicenseType, LicenseStatus)
- **DTOs:** `App\DTOs` (e.g. CreateCheckoutSessionData)
- **Contracts:** `App\Contracts\Repositories`
- **Repositories:** `App\Repositories` (ProjectRepository, OrderRepository)
- **Services:** `App\Services\Payment\PaymentService`
- **Events/Listeners:** `PaymentCompleted`, `SendPaymentConfirmationNotification`
- **Webhook:** `App\Http\Controllers\Api\StripeWebhookController` (POST `/api/stripe/webhook`)

## Rate limiting

Consider adding throttle middleware to auth and checkout routes in `routes/web.php` and `app/Http/Kernel.php` (or `bootstrap/app.php` in Laravel 11) if you need stricter rate limiting.

## License

Proprietary.
