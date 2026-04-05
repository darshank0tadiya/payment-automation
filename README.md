# PayFlow – Payment Automation Platform

A full-stack payment automation platform built with **Laravel** supporting dual payment gateway integration (**Razorpay** and **Stripe**), automated invoice generation, and real-time transaction tracking.

![Dashboard Preview](screenshot.png)

## Features

- Dual payment gateway support: Razorpay & Stripe
- Automated invoice generation and PDF export
- Real-time transaction status tracking
- Webhook handling for payment events
- Refund and payout management
- Customer billing portal
- Revenue analytics dashboard
- Email notifications for payment events

## Tech Stack

| Layer | Technology |
|---|---|
| Backend | PHP 8.x, Laravel 10 |
| Frontend | JavaScript, jQuery, HTML5, CSS3 |
| Database | MySQL 8.0 |
| Payment Gateways | Razorpay SDK, Stripe SDK |
| PDF Generation | DomPDF (barryvdh/laravel-dompdf) |
| Queue | Laravel Queue (Redis) |
| Email | Laravel Mail + SMTP |

## Installation

```bash
git clone https://github.com/YOUR_USERNAME/payment-automation.git
cd payment-automation

composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

## Environment Variables

```
# Razorpay
RAZORPAY_KEY=rzp_test_xxxxxxxxxxxxxx
RAZORPAY_SECRET=your_razorpay_secret

# Stripe
STRIPE_KEY=pk_test_xxxxxxxxxxxxxx
STRIPE_SECRET=sk_test_xxxxxxxxxxxxxx

# Webhook secrets
RAZORPAY_WEBHOOK_SECRET=your_webhook_secret
STRIPE_WEBHOOK_SECRET=whsec_xxxxxxxxx
```

## Key Flows

### Payment Flow
```
Customer → Select Gateway → Checkout → Gateway API → Webhook → DB Update → Email
```

### Invoice Flow
```
Create Invoice → Generate PDF → Send Email → Track Status → Auto-Reminder
```

## API Endpoints

```
POST /api/payment/razorpay/create   – Create Razorpay order
POST /api/payment/razorpay/verify   – Verify payment signature
POST /api/payment/stripe/intent     – Create Stripe payment intent
POST /api/payment/stripe/confirm    – Confirm Stripe payment
POST /api/webhooks/razorpay         – Razorpay webhook handler
POST /api/webhooks/stripe           – Stripe webhook handler
GET  /api/invoices                  – List invoices
POST /api/invoices                  – Create invoice
GET  /api/transactions              – Transaction history
```

## License

MIT License – Built by [Darshan Kotadiya](mailto:darshankotadiya9273@gmail.com)
