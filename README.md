# Laravel / Inertia (Vue) – Template

A starter kit for Laravel apps using Inertia.js and Vue.js.

## Features

- **Item Management System**: Full CRUD functionality for managing items with rich text descriptions, image uploads, and infinite scroll pagination
- **Role-Based Access Control**: Users with different roles have different access levels
- **Quill Editor**: Rich text editing for item descriptions using Quill editor
- **Image Upload**: Support for image uploads with preview functionality

## Getting Started Locally

### Prerequisites

- PHP 8.4+
- Composer
- Node.js / Bun
- Laravel Herd (recommended) or any local PHP development environment

### Installation

1. **Clone the repository and install dependencies:**

```bash
composer install
bun install
```

2. **Set up environment:**

```bash
cp .env.example .env
```

3. **Configure your database in `.env`:**

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

4. **Run migrations and seeders:**

```bash
php artisan migrate:fresh --seed
```

This will:
- Create all database tables
- Seed roles and permissions (super-admin, admin, user)
- Create test users (super-admin and admin)
- **Create 30 sample items** via the `ItemSeeder`

5. **Build frontend assets:**

```bash
bun run build
```

Or for development with hot reload:

```bash
bun run dev
```

6. **Create storage link (for image uploads):**

```bash
php artisan storage:link
```

7. **Access the application:**

start the development server:
```bash
php artisan serve
```

## Item Management

The application includes a complete item management system accessible via the "Items" menu in the navigation.

### Features

- **Create Items**: Add new items with title, rich text description, and image
- **Edit Items**: Update existing items (only your own items, unless you're a super-admin)
- **Delete Items**: Remove items (only your own items, unless you're a super-admin)
- **Infinite Scroll**: Items list uses infinite scroll pagination (10 items per page)
- **Quill Editor**: Rich text editing for descriptions using Quill editor
- **Image Upload**: Upload and preview images for items

### Validation Rules

The item management system includes comprehensive validation to ensure data integrity:

**Create Item Validation:**
- **Title**: Required, must be a string, maximum 255 characters
- **Description**: Optional, must be a string (supports rich text from Quill editor)
- **Image**: Optional, must be a valid image file, maximum size 2MB (2048 KB)

**Update Item Validation:**
- **Title**: Required, must be a string, maximum 255 characters
- **Description**: Optional, must be a string (supports rich text from Quill editor)
- **Image**: Optional, must be a valid image file, maximum size 2MB (2048 KB)
- **Remove Image**: Optional boolean flag to remove existing image

All validation errors are displayed to users in real-time through the Inertia form component, providing immediate feedback on invalid input.

### Role-Based Access

**Important Assumption**: The item management system implements role-based access control:

- **Super-Admin Role**: 
  - Can view **all items** from all users
  - Can edit and delete **any item** (regardless of creator)
  - Full access to the item management system

- **Admin and User Roles**:
  - Can only view **their own items** (items they created)
  - Can only edit and delete **their own items**
  - Cannot access items created by other users

This access control is implemented in the `ItemsController` and ensures data privacy and proper authorization based on user roles.

### Default Seeded Data

When you run `php artisan migrate:fresh --seed`, the `ItemSeeder` will create:
- **15 sample items** with random data
- Items are assigned to random users (including the seeded super-admin and admin users)

You can test the role-based access by:
1. Logging in as super-admin (see `config/seed.php` for credentials)
2. Logging in as admin (see `config/seed.php` for credentials)
3. Creating a new user account and creating items

## Development

### Running Tests

```bash
php artisan test
```

### Code Formatting

```bash
vendor/bin/pint
```

### Building for Production

```bash
composer run build:prod
```
