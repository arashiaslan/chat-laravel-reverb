# Laravel Reverb Real-Time Chat

A modern, real-time messaging application built with Laravel, Reverb (WebSockets), Alpine.js, and Tailwind CSS. The interface features a clean, highly symmetrical layout reminiscent of popular web messaging platforms like WhatsApp Web.

## Prerequisites

Before you begin, ensure you have the following installed on your machine:
- **PHP 8.2** or higher
- **Composer** (PHP dependency manager)
- **Node.js & npm**
- **SQLite** (default database)

---

## Installation & Setup

1. **Clone the repository** (if you haven't already)
   ```bash
   git clone <repository-url>
   cd chat-reverb
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install JavaScript dependencies**
   ```bash
   npm install
   ```

4. **Environment Setup**
   Copy the example environment file:
   ```bash
   cp .env.example .env
   ```
   Generate the application key:
   ```bash
   php artisan key:generate
   ```

5. **Database Migration**
   This application is set to use an SQLite database by default. Run the database migrations to create the required `users` and `messages` tables:
   ```bash
   php artisan migrate
   ```
   *(If your terminal prompts you to create the `database.sqlite` file, type `yes` or hit enter.)*

---

## Running the Application Locally

For the chat system to work with real-time WebSockets, you must run multiple processes simultaneously. Open your terminal and use **separate tabs or windows** to run the following commands:

**Terminal 1: Start the Laravel PHP Server**
```bash
php artisan serve
```
*Your application will now be accessible at `http://127.0.0.1:8000`.*

**Terminal 2: Start the Vite Frontend Development Server**
```bash
npm run dev
```
*This continuously compiles Tailwind CSS and Alpine.js assets.*

**Terminal 3: Start the Laravel Reverb WebSocket Server**
```bash
php artisan reverb:start
```
*This starts the local Reverb engine which pushes live messages to active browser clients instantly.*

*(Optional Note: If you ever change the broadcasting logic from `ShouldBroadcastNow` to standard queued `ShouldBroadcast`, you will also need a fourth terminal running `php artisan queue:work`)*

---

## Testing the Chat Functionality

To fully view the real-time capabilities on a single machine:

1. Open your standard web browser and go to `http://127.0.0.1:8000`.
2. Register a new account (e.g., **User A**).
3. Open an **Incognito / Private Window** (or an entirely different browser like Firefox/Edge) and register a second account (e.g., **User B**).
4. Click on the **Chat** link in the top navigation menu in both windows.
5. In User A's window, select User B from the contacts sidebar. 
6. Do the same in User B's window.
7. Send a message! It will instantly appear on the other browser screen without any page-reloading.

---

## Technologies Used
- **Laravel Framework** (Backend Routing, Authentication, Models)
- **Laravel Reverb & Echo** (WebSocket Broadcasting for real-time messaging)
- **Tailwind CSS** (Utility-first styling framework)
- **Alpine.js** (Lightweight frontend reactivity/Javascript logic)
