# Real-time Notifications Guide

This guide explains how the real-time notification system works, how it was built, and how you can use it to send custom notifications to admins anywhere in your code.

## 🛠️ How It Works

The system uses three main components:
1. **Laravel Reverb**: The WebSocket server that pushes real-time updates to the browser.
2. **Laravel Echo**: The frontend JavaScript library that listens for incoming WebSocket messages.
3. **Telegram Bot API**: Sends HTTP requests to your Telegram bot.

When a specific event happens (like a user logging in), a Listener intercepts it, broadcasts a message over WebSockets to the web dashboard, and simultaneously sends an API request to Telegram.

---

## 📁 Key Files & Components

Here are the files we created/modified to make this work:

1. **`app/Events/AdminAlertEvent.php`**
   - **What it does:** This is the broadcast event. It carries a `$message` and broadcasts it on a private channel named `admin.notifications`.
   
2. **`app/Listeners/SendAdminNotification.php`**
   - **What it does:** This listens for Laravel's built-in `Login` and `Registered` events. When one occurs, it:
     1. Triggers the `AdminAlertEvent` for the web dashboard.
     2. Fetches all Admin users who have a `telegram_id` linked.
     3. Sends a direct HTTP request to Telegram for each admin.

3. **`app/Providers/AppServiceProvider.php`**
   - **What it does:** We registered the `SendAdminNotification` listener here so Laravel knows to run it whenever someone logs in or registers.

4. **`routes/channels.php`**
   - **What it does:** Secures the WebSocket channel. It ensures that only users with the `admin` role can listen to the `admin.notifications` channel.

5. **`resources/views/home/layouts/app.blade.php`**
   - **What it does:** Contains the frontend JavaScript (using Laravel Echo) that listens to the `admin.notifications` channel. When it hears a message, it plays the sound and shows the Tailwind Toast alert.

---

## 🚀 How to Send Your Own Custom Notifications

You don't have to limit notifications to just login or registration! You can easily trigger this notification anywhere in your code (e.g., when a candidate applies for a job, or an interview is scheduled).

Simply use the `event()` helper with the `AdminAlertEvent` class:

```php
use App\Events\AdminAlertEvent;

// Trigger this anywhere in your controllers, jobs, or services!
event(new AdminAlertEvent('🚀 A new candidate just applied for the Senior Developer role!'));
```
*(Note: If you want Telegram integration for custom events, you can either put the Telegram HTTP call in the controller/job, or modify the `AdminAlertEvent` listener to handle it globally.)*

---

## 💻 How to Run the System Locally

For the real-time web alerts to work on your local machine, you must run the WebSocket server alongside your standard local development server.

Open separate terminal tabs and run these three commands:

1. **Start the Laravel App:**
   ```bash
   php artisan serve
   ```
2. **Start the Reverb WebSocket Server:**
   ```bash
   php artisan reverb:start
   ```
3. **Start the Vite Frontend compiler:**
   ```bash
   npm run dev
   ```

### Troubleshooting
- **No Sound?** Browsers block audio from playing if the user hasn't interacted with the page yet. Click anywhere on the dashboard first to allow the browser to play the notification sound.
- **No Toast?** Make sure you ran `npm run build` or `npm run dev` to compile the `app.js` file, and ensure you are logged in as a user with the `admin` role.
- **No Telegram Message?** Ensure your `TELEGRAM_BOT_TOKEN` is set in your `.env` file and that your admin user has successfully linked their Telegram account using the `/login` command on Telegram.
