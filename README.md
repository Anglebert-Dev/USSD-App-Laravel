# USSD Wallet

A mobile wallet accessible via USSD, built with Laravel and Africa's Talking.

Users can register, login with a PIN, deposit, withdraw, and check their balance or transaction history — all from any phone without internet.

## What it does

- Register with name and PIN
- Login with PIN
- Deposit money
- Withdraw money (blocked if insufficient balance)
- Check balance
- View last 5 transactions

## Africa's Talking Setup

1. Go to [Africa's Talking](https://africastalking.com) and create an app
2. Create a USSD service code
3. Set the callback URL to:
   ```
   https://your-domain.com/api/ussd
   ```
4. Method: **POST**

## Local Setup

```bash
cp .env.example .env
composer install
php artisan key:generate
php artisan migrate
php artisan serve
```

Then expose it with ngrok:

```bash
ngrok http 8000
```

Paste the ngrok URL as the callback: `https://xxxx.ngrok-free.app/api/ussd`

## Environment

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ussd_wallet
DB_USERNAME=root
DB_PASSWORD=your_password

SESSION_DRIVER=file
```
