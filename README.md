# Raw PHP Blog System

This project implements the requested blog system using raw PHP and MySQL.

## Features

- User registration with name, email, phone, and password
- Login with email and password
- Two user types: `admin` and `user`
- Default registered users are created as `user`
- User dashboard with personal blog list
- Blog create, update, details view, publish, and unpublish
- Commenting on other users' published blogs
- Image upload for blog posts

## Setup

1. Create the database and tables by importing [`database.sql`](/home/y-h-w-a-c-h/Desktop/module19/database.sql).
2. Update database credentials in [`config.php`](/home/y-h-w-a-c-h/Desktop/module19/config.php) if needed.
3. Serve the project with PHP, for example:

```bash
php -S localhost:8000
```

4. Open `http://localhost:8000/index.php`

## Default Admin Login

- Email: `admin@example.com`
- Password: `password123`
