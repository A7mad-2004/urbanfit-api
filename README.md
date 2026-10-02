# UrbanFit

An e-commerce clothing store built with Laravel. It has a customer-facing storefront for browsing and buying, and a full admin dashboard for managing the store.

## Project Idea

UrbanFit is an online clothing platform: customers browse products by category, add them to the cart (choosing size and quantity), apply a discount coupon, and complete the order. Admins have a separate dashboard (`/dashboard`) to manage products, categories, orders, and coupons, and to keep track of customers.

## Tech Stack

- **Backend:** PHP 8.2+ / Laravel 12
- **Frontend:** Blade Templates + CSS (no frontend framework), Vite 
- **Database:** Eloquent ORM (SQLite by default per `.env.example`, and switchable to any database Laravel supports)
- **Authentication:** Standard login/registration + Google login (Laravel Socialite) - (OAuth)
- **UI Libraries:** Font Awesome (icons), AOS (scroll animations), Chart.js (charts in the admin dashboard)
- **Version Control:** Git + GitHub
- **Dev Tools:** Laravel Pint (code formatting), Pail (real-time logs), Sail, 

## General Structure

The project is split into two main parts under `app/Http/Controllers`:

### 1. Customer Side (`Controllers/User`)
- `landingController` — Home page
- `shopController` — Product browsing page
- `UserProductController` — Product details page
- `cartController` — Shopping cart management (add/remove/clear, apply coupon)
- `orderController` — Create and track orders
- `profileController` — Edit account details and password

### 2. Admin Dashboard (`Controllers/Admin`)
- `dasboardController` — Dashboard home page (general statistics)
- `productController` — Full CRUD for products
- `categoryController` — CRUD for categories
- `couponController` — CRUD for discount coupons
- `adminOrderController` — View orders and update their status (pending / accepted / rejected / returned)
- `customerController` — View the customer list and each customer's details (number of orders, number of products purchased, total spent — all calculated directly through Eloquent relationships, with no extra stored columns)

The admin dashboard is protected by a double middleware: `auth` + `admin` (checks the `role` column in the `users` table, with possible values `admin` or `user`).

## Core Data Models

| Model | Description |
|---|---|
| `User` | The user (customer or admin depending on `role`), with `orders`, `cart`, and `orderItems` relationships |
| `Product` | The product (price, quantity, size, status, featured or not), linked to a `Category` |
| `ProductImage` | Additional images for a product |
| `Category` | Product category |
| `Cart` / `CartItem` | The user's cart and its contents |
| `Order` / `OrderItem` | The order and its contents, linked to an optional coupon and a shipping address |
| `Coupon` | Discount coupons (discount percentage, usage limit, times used) |


## Using Database Transactions

The project uses **Database Transactions** (`DB::transaction`) for operations that modify multiple tables at once, to guarantee they run **all or nothing**. If any error occurs midway, an automatic **rollback** restores the data to its previous state, so no incomplete or inconsistent data is left in the database.

Example: when creating a new order (`orderController`), the following steps run inside a single transaction:

1. Create the `Order` record.
2. Create `OrderItem` records for each product in the cart.
3. Decrease the products' stock quantities.
4. Increase the coupon usage counter (if a coupon was applied).
5. Clear the cart (`Cart` / `CartItem`).

If any step fails (for example, there isn't enough stock), all changes are rolled back and no partial order is recorded.

## Running Locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run dev   # or: composer run dev to run the server + queue together
```
