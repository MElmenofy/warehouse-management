# 🧾 Laravel Queue Setup (Database Driver)

This guide explains how to set up and run Laravel queues using the **database** driver.

---

## ✅ 1. Set Queue Driver in `.env`

Update your `.env` file:

```env
QUEUE_CONNECTION=database
```

## ✅ 2. Create the Queue Table

Run the following command to create the queue table:

```bash
php artisan queue:table
php artisan migrate
php artisan queue:work
```
