# PayFlow — Laravel PayPal Payment Integration

A complete product → checkout → PayPal payment → order confirmation flow built with Laravel.

## Setup Instructions

### 1. Install Laravel (if starting fresh)
```bash
composer create-project laravel/laravel payflow
cd payflow
```

### 2. Copy project files
Copy all files from this `laravel-payflow/` directory into your Laravel project, merging with the existing structure.

### 3. Install PayPal package
```bash
composer require srmklive/paypal:~3.0
```

### 4. Publish PayPal config
```bash
php artisan vendor:publish --provider="Srmklive\PayPal\Providers\PayPalServiceProvider"
```
Or use the `config/paypal.php` included in this project.

### 5. Configure environment
Add to your `.env`:
```
PAYPAL_MODE=sandbox
PAYPAL_CLIENT_ID=your-sandbox-client-id
PAYPAL_CLIENT_SECRET=your-sandbox-client-secret
```

#### Get PayPal Sandbox Credentials:
1. Go to https://developer.paypal.com
2. Log in → Dashboard → Apps & Credentials
3. Switch to **Sandbox**
4. Create an App → Copy Client ID and Secret

### 6. Database setup
```bash
php artisan migrate
php artisan db:seed --class=ProductSeeder
```

### 7. Run the app
```bash
php artisan serve
```
Visit `http://localhost:8000`

## Payment Flow

```
Products Page → Select Product → Checkout (enter name/email)
    → Redirect to PayPal → Pay → Return to app
    → Order Confirmation Page (with order details)
```

## File Structure

```
app/
  Http/Controllers/
    ProductController.php    — Products listing
    CheckoutController.php   — Checkout form & order creation
    PayPalController.php     — PayPal create/capture/cancel
    OrderController.php      — Order confirmation
  Models/
    Product.php
    Order.php
config/
  paypal.php                 — PayPal configuration
database/
  migrations/                — Products & orders tables
  seeders/
    ProductSeeder.php        — Sample products
resources/views/
  layouts/app.blade.php      — Base layout
  products/index.blade.php   — Product grid
  checkout/show.blade.php    — Checkout form
  orders/confirmation.blade.php — Success page
routes/
  web.php                    — All routes
```
