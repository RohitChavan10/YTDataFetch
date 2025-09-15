# YTDataFetch

YTDataFetch is a **Laravel-based web application** for fetching and displaying YouTube channel and video data. It uses **YouTube Data API** and provides a web interface built with **Blade templates** for easy viewing and management.

---

## Features

- Fetch video details (title, description, views, likes, etc.) from YouTube channels
- View and manage fetched data using a clean Laravel Blade frontend
- Dashboard for analytics and statistics
- Easy to extend with additional APIs or features

---

## Requirements

- PHP >= 8.1
- Composer
- Node.js & npm
- MySQL or any supported Laravel database
- YouTube Data API key

---

## Installation

1. Clone the repository:
```bash
git clone https://github.com/RohitChavan10/YTDataFetch.git
cd YTDataFetch

2. Install PHP dependencies:

composer install

3.Copy .env.example to .env and set your database and API credentials:

cp .env.example .env
php artisan key:generate


Add your YouTube API key:

YOUTUBE_API_KEY=YOUR_API_KEY
5. Run migrations:

php artisan migrate
