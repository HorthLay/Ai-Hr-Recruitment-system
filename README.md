# RecruitAI - AI HR Recruitment System

RecruitAI is a modern, high-performance Human Resources and Recruitment system built with Laravel 11. It is designed to accelerate talent pipelines, manage candidates, and organize human resources efficiently with an intuitive, dynamic interface.

## 🚀 Features

- **Dynamic Dashboard & UI**: A beautifully crafted dashboard utilizing Tailwind CSS (via CDN) and Google Material Symbols, featuring responsive design, glassmorphism, and smooth micro-interactions.
- **Advanced Authentication**:
  - **Telegram Bot Authentication**: Custom login flow allowing users to log in securely via a Telegram bot with real-time web polling.
  - **Google OAuth**: Integrated with Laravel Socialite for one-click Google sign-in.
  - **Account Binding**: Users can link and unlink their Google and Telegram accounts dynamically from their profile settings.
- **Role-Based Access Control (RBAC)**: Flexible role management system where administrators can define dynamic access to specific tabs/modules across the application.
- **User Management**: Complete CRUD capabilities for user management, including real-time profile picture uploads and previews.
- **Interactive UI Elements**: Custom modals, floating action buttons (FAB), toast notifications, and real-time state feedback for a seamless user experience.

## 🛠️ Tech Stack

- **Framework**: [Laravel 11.x](https://laravel.com)
- **Language**: PHP 8.3+
- **Frontend**: Blade Templating, Tailwind CSS, Vanilla JavaScript
- **Database**: SQLite / MySQL / PostgreSQL (Configurable via `.env`)
- **OAuth**: Laravel Socialite

## 📦 Requirements

- PHP >= 8.3
- Composer
- Node.js & NPM (optional, for asset bundling if required in the future)

## ⚙️ Installation & Setup

1. **Clone the repository** (if applicable):
   ```bash
   git clone <repository-url>
   cd ai-recruitment-system
   ```

2. **Install PHP Dependencies**:
   ```bash
   composer install
   ```

3. **Environment Setup**:
   Copy the example environment file and generate an application key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database Configuration**:
   Update your `.env` file with your database credentials. For SQLite (default):
   ```bash
   touch database/database.sqlite
   ```
   Then run the migrations to set up your tables:
   ```bash
   php artisan migrate
   ```

5. **Storage Link**:
   Create a symbolic link for public file storage (necessary for user profile pictures):
   ```bash
   php artisan storage:link
   ```

6. **Configure External APIs (.env)**:
   You will need to set up credentials for Google and Telegram authentication to work properly:
   ```env
   # Google Socialite Credentials
   GOOGLE_CLIENT_ID=your-google-client-id
   GOOGLE_CLIENT_SECRET=your-google-client-secret
   GOOGLE_REDIRECT_URI="${APP_URL}/auth/google/callback"

   # Telegram Bot Configuration
   TELEGRAM_BOT_TOKEN=your-telegram-bot-token
   TELEGRAM_BOT_USERNAME=your-telegram-bot-username
   ```

## 🏃‍♂️ Running the Application

To run the application locally, you will need to start two processes.

1. **Start the Laravel Development Server**:
   ```bash
   php artisan serve
   ```
   The application will be accessible at `http://127.0.0.1:8000`.

2. **Start the Telegram Polling Daemon**:
   In a separate terminal tab, run the custom artisan command to listen for Telegram bot interactions (used for login and account binding):
   ```bash
   php artisan telegram:poll
   ```

## 🔒 Security

- Sensitive routes are protected by robust middleware (`auth`, `active`, and custom `tab.access` policies).
- Account unlinking logic ensures that a user cannot unlink an authentication method if it is their *only* active way to log in.
- All file uploads are strictly validated and stored securely in the `storage/app/public` directory.

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
