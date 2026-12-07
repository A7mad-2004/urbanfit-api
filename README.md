# UrbanFit

UrbanFit is an online clothing store built as a graduation project. Customers browse products, add them to a cart, apply discount coupons, and place orders. Admins manage the store from a dashboard.

On top of the regular store features, the project adds some **smart features**:

- **Product recommendations** based on how customers interact with products.
- **Customer segmentation** using RFM analysis.
- **Sales forecasting** for the next month.

The project is split into two repositories:

| Part | Tech | Repository |
|---|---|---|
| **Backend** (this repo) | Laravel 12, REST API | [A7mad-2004/urbanFit](https://github.com/A7mad-2004/urbanFit) |
| **Frontend** | Next.js 16 + React 19 + TypeScript | [A7mad-2004/urbanFit_front2](https://github.com/A7mad-2004/urbanFit_front2) |

---

## Architecture

```
┌──────────────────────────┐        HTTP + cookie "token"        ┌──────────────────────────────┐
│   Next.js frontend       │  ─────────────────────────────────▶ │   Laravel backend (API)      │
│   http://localhost:3000  │                                     │   http://localhost:8000/api  │
│                          │ ◀─────────────────────────────────  │                              │
│  /User/*   customer UI   │              JSON                   │  Sanctum auth                │
│  /Admin/*  admin UI      │                                     │  Recommendation engine       │
│  proxy.ts  route guard   │                                     │  RFM + Sales forecast        │
└──────────────────────────┘                                     │  mPDF invoices, Mail         │
                                                                 └──────────────┬───────────────┘
                                                                                │ Eloquent
                                                                         ┌──────▼──────┐
                                                                         │  Database   │
                                                                         └─────────────┘
```

- The frontend talks to the backend only through the JSON API (`routes/api.php`).
- Some admin pages (orders, categories, coupons, customers, PDF invoice) are still Blade views served from `routes/web.php`. The project started as a Blade app and is moving to the API.

---

## Features

### Customer
- Landing page with featured products.
- Shop page with search by name, category filter, price sorting, and tabs for **All**, **Best Sellers** and **Featured**, with pagination.
- Product details page with three recommendation lists: similar products, products from the same category, and trending products.
- Cart: add a product with a size and quantity, edit an item, remove an item, and check that enough stock is available.
- Discount coupons: preview the discount before placing the order.
- Orders: place an order (cash on delivery) with a shipping address, list your orders filtered by status, view order details, and cancel an order while it is still `pending`.
- Profile: update account details and change the password.
- Registration, login, and **Login with Google**.
- A **welcome email** after registration, with a welcome coupon code.
- An **order status email** when an admin accepts or cancels an order, with a progress tracker and the order summary.

### Admin
- Dashboard: total sales, number of users, number of orders, and the 10 latest orders.
- Products: full CRUD with image upload and a "featured" flag.
- Categories and coupons: full CRUD.
- Orders: filter by status, search by order ID, view details, change the status, and download a **PDF invoice** (Arabic and RTL supported through mPDF).
- Customers: list and search customers (name, email, phone). Each customer shows their order count, items purchased and total spent. These numbers are calculated from Eloquent relationships (`withCount` / `withSum`), not stored in extra columns.
- **RFM analysis**: run the analysis and browse customers by segment.

---

## Tech Stack

**Backend**
- PHP 8.2+ / Laravel 12
- Laravel Sanctum: API tokens, stored in an HttpOnly cookie
- Laravel Socialite: Google OAuth
- [`awais69735/recommendation-engine`](https://packagist.org/packages/awais69735/recommendation-engine): recommendations
- mPDF: PDF invoices
- Laravel Mail: welcome and order status emails
- Eloquent ORM: SQLite by default, MySQL supported (the sales forecast needs MySQL, see below)
- Dev tools: Laravel Pint, Pail, Sail, PHPUnit

**Frontend**
- Next.js 16 (App Router) + React 19 + TypeScript
- Tailwind CSS 4
- Axios: API calls with `withCredentials`
- Swiper: sliders

---

## Authentication Flow

1. `POST /api/login` or `POST /api/register` checks the credentials and creates a Sanctum token.
2. The token is **not returned in the response body**. It is sent back as an `HttpOnly`, `SameSite=Lax` cookie named `token`, valid for 7 days. It is only marked `secure` in production. JavaScript in the browser cannot read it, which protects it from XSS.
3. The `TokenFromCookie` middleware (added to the `api` group) reads the cookie and sets the `Authorization: Bearer <token>` header. Sanctum then authenticates the request as usual. The `token` cookie is excluded from Laravel's cookie encryption.
4. The `admin` middleware (`CheckisAdmin`) checks the `role` column in `users` (`admin` / `user`). It returns `403` as JSON for API requests and an error page for web requests.
5. On the frontend, `proxy.ts` guards the `/User/*` and `/Admin/*` routes:
   - Without a token, the user is redirected to `/login`.
   - For `/Admin/*`, it calls `GET /api/user` to get the role. Non-admins are redirected to the landing page.
   - Landing, shop and product details pages are public.
6. **Google login:** `/api/auth/google` redirects to Google. The callback creates the user if needed, sets the same `token` cookie, and redirects to `FRONTEND_URL/login?role=...`.
7. `POST /api/logout` deletes the token from the database and removes the cookie.

Login and register are rate-limited with `throttle:5,1140`.

---

## Smart Features

### 1. Product Recommendations
Built on `awais69735/recommendation-engine` (settings in `config/recommendation.php`). The `Product` model uses the `CanBeRecommended` trait.

**Tracked interactions:**
| Event | Where |
|---|---|
| `viewed` | Opening a product page (`UserProductController@show`), when the user is logged in |
| `added_to_cart` | Adding a product to the cart (`cartController@store`) |
| `purchased` | Placing an order (`orderController@store`) |

Each interaction has a weight (for example, a purchase counts more than a view). The interactions are saved in the `recommendation_*` tables.

**What the product page returns:**
- `recommendations`: item-based collaborative filtering ("customers who interacted with this product also interacted with…"). If there is no data yet (a new store or a new user), it falls back to the **most popular** products.
- `categoryRecommendations`: 4 random products from the same category.
- `trending`: products that are trending right now. Recent interactions count more (decay factor `0.9`).

### 2. RFM Customer Segmentation
`App\Services\RFMAnalysisService` scores every customer using their **completed** orders:

| Metric | Meaning |
|---|---|
| **R**ecency | Days since the customer's last order (lower is better) |
| **F**requency | Number of orders |
| **M**onetary | Total amount spent |

Each metric gets a **1–5 score** from the customer's percentile rank among all customers. Customers are then grouped into segments:

| Segment | Rule |
|---|---|
| Champions | R ≥ 4, F ≥ 4, M ≥ 4 |
| Loyal Customers | R ≥ 3, F ≥ 4 |
| Potential Loyalists | R ≥ 4, F ≥ 2 |
| At Risk | R ≤ 2, F ≥ 3 |
| Lost Customers | R ≤ 2, F ≤ 2 |
| Regular Customers | Everyone else |

Results are saved in `customer_rfm_scores` (one row per user, updated each run).
- `POST /api/admin/rfm/analyze` runs the analysis.
- `GET /api/admin/rfm?segment=...` returns paginated results with statistics for each segment.

### 3. Sales Forecast
`App\Services\SalesForecastService` predicts next month's sales from past **full months** of completed orders. It needs at least 3 months of data and combines two methods:

1. **Weighted moving average** of the last 3 months, with weights 1, 2 and 3 (the most recent month counts most).
2. **Growth-based forecast**: last month × (1 + average monthly growth rate). The growth rate is capped between −50% and +50%.

The final forecast is the average of the two. The result also includes both partial forecasts and the average growth rate.

> **Note:** `SalesForecastController` is not registered in `routes/api.php` yet. The query uses MySQL's `DATE_FORMAT`, so the forecast only works on MySQL.

---

## Database Transactions

Operations that change several tables at once run inside `DB::transaction`. Either everything is saved, or everything is rolled back.

**Placing an order** (`orderController@store`). The total is calculated **on the server** from the cart, never taken from the frontend:
1. Before the transaction: check that the cart is not empty, every product still exists, there is enough stock, and the coupon is valid.
2. Apply the coupon discount and decrease the coupon's remaining uses (`limited_order`).
3. Create the `Order`.
4. Create one `OrderItem` per cart item, record a `purchased` interaction, and decrease the product stock.
5. Empty the cart.

**Cancelling an order** (`orderController@destroy`, only while the order is `pending`):
1. Return each item's quantity to stock.
2. Give the coupon use back.
3. Set the order status to `cancelled`.

---

## Data Models

| Model | Description |
|---|---|
| `User` | Customer or admin (`role`). Relations: `orders`, `cart`, `orderItems` (has-many-through), `rfmScore` |
| `Product` | Name, description, price, size, stock, image, `is_featured`. Belongs to a `Category`. Soft-deletes. Can be recommended |
| `ProductImage` | Extra images for a product |
| `Category` | Product category, with an image |
| `Cart` / `CartItem` | One cart per user. Each item has a size and quantity |
| `Order` / `OrderItem` | Status `pending` / `completed` / `cancelled`, total, payment method, address, optional coupon. Soft-deletes |
| `Coupon` | Code, discount percentage (`discount_amount`), remaining uses (`limited_order`), `used_count`. Soft-deletes |
| `CustomerRfmScore` | RFM values, scores, total score and segment for each customer |

The recommendation engine adds these tables: `recommendation_interactions`, `recommendation_scores`, `recommendation_cache`, `recommendation_settings`, `recommendation_models` and `recommendation_algorithm_results`.

---

## API Endpoints

Base URL: `http://localhost:8000/api`

### Public
| Method | Endpoint | Description |
|---|---|---|
| POST | `/register` | Create an account (also sends the welcome email) |
| POST | `/login` | Log in |
| GET | `/auth/google` | Start Google login |
| GET | `/auth/google/callback` | Google OAuth callback |
| GET | `/landing` | Products for the landing page |
| GET | `/shop` | Product list. Query: `name`, `category_id`, `sort` (`latest` / `asc` / `desc`), `tab` (`all` / `bestsellers` / `featured`), `page` |
| GET | `/product/{id}` | Product details and recommendations |

### Authenticated (`auth:sanctum`)
| Method | Endpoint | Description |
|---|---|---|
| GET | `/user` | Current user (id, name, email, role) |
| POST | `/logout` | Log out |
| GET | `/cart` | Cart items and total |
| POST | `/cart/{productId}/add` | Add to cart. Body: `size`, `quantity` |
| GET | `/cart/{itemId}/edit` | Get a cart item |
| PUT | `/cart/{itemId}/update` | Update a cart item's quantity or size |
| DELETE | `/cart/{itemId}/remove` | Remove a cart item |
| DELETE | `/cart/clear` | Remove all items from the cart |
| POST | `/applycoupon` | Preview a discount. Body: `coupon_code`, `total` |
| GET | `/orders` | My orders. Query: `status`, `page` |
| POST | `/orders` | Place an order. Body: `address`, `coupon_code?` |
| GET | `/orders/{id}` | Order details |
| DELETE | `/orders/{id}` | Cancel a pending order |

### Admin (`auth:sanctum` + `admin`)
| Method | Endpoint | Description |
|---|---|---|
| GET | `/admin/dashboard` | Dashboard statistics and latest orders |
| GET / POST / PUT / DELETE | `/products` | Product CRUD |
| POST | `/admin/rfm/analyze` | Run RFM analysis |
| GET | `/admin/rfm` | RFM results. Query: `segment`, `page` |

### Admin web pages (Blade, `routes/web.php`)
`/AdminOrders` (list, details, status update, `/{id}/invoice` PDF), `/categories`, `/coupons`, `/customers`.

---

## Project Structure

```
app/
├── Helper/helpers.php            # image_upload(), applyCoupon(), applyCouponforview()
├── Http/
│   ├── Controllers/
│   │   ├── Admin/                # dashboard, products, categories, coupons, orders,
│   │   │                         # customers, RFMController, SalesForecastController
│   │   ├── Auth/authController   # register / login / logout (API + cookie)
│   │   ├── AuthGoogle/           # Google OAuth (Socialite)
│   │   └── User/                 # landing, shop, product, cart, orders, profile
│   └── Middleware/
│       ├── CheckisAdmin.php      # "admin" alias
│       └── TokenFromCookie.php   # cookie "token" → Bearer header
├── Mail/
│   ├── WelcomeMail.php
│   └── OrderStatusMail.php       # sent from adminOrderController@updateStatus
├── Models/
└── Services/
    ├── RFMAnalysisService.php
    └── SalesForecastService.php
config/recommendation.php         # recommendation engine settings
resources/views/                  # Blade views (admin pages, invoice)
resources/views/emails/           # email templates (shared layout, welcome, order status)
public/email/icons/               # email icons (PNG, brand color, embedded in each email)
routes/api.php                    # main JSON API
routes/web.php                    # Blade admin pages and the PDF invoice
```

---

## Running Locally

### Backend (this repo)
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan storage:link   # product images are served from /storage
npm install
composer run dev            # runs serve + queue + logs (pail) + vite together
```

Add these to `.env`:

```env
APP_URL=http://localhost:8000
FRONTEND_URL=http://localhost:3000

# Google login
GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
GOOGLE_REDIRECT_URI=http://localhost:8000/api/auth/google/callback

# Emails (MAIL_MAILER=log writes emails to storage/logs instead of sending them)
MAIL_MAILER=smtp
MAIL_HOST=
MAIL_PORT=
MAIL_USERNAME=
MAIL_PASSWORD=

# The recommendation engine uses Redis by default. Without Redis, use:
RECOMMENDATION_CACHE_DRIVER=database
RECOMMENDATION_QUEUE_CONNECTION=database
```

CORS and Sanctum already allow `http://localhost:3000` (see `config/cors.php` and `config/sanctum.php`).

To make a user an admin, set `role = 'admin'` on their row in the `users` table.

### Frontend
```bash
git clone https://github.com/A7mad-2004/urbanFit_front2.git
cd urbanFit_front2
npm install
echo "NEXT_PUBLIC_API_URL=http://localhost:8000/api" > .env.local
npm run dev                 # http://localhost:3000
```
