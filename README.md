# Ticketing App

A comprehensive event ticketing application built with Laravel.

## Features

-   **Event Management**: Create, update, and delete events.
-   **Ticket Management**: Manage ticket types, pricing, and stock for each event.
-   **Category Management**: Organize events into categories.
-   **User Authentication**: Secure login and registration system.
-   **Checkout System**: Purchase tickets for events.
-   **Admin Dashboard**: Centralized control panel for administrators.
-   **Responsive Design**: Optimized for both desktop and mobile devices.

## Tech Stack

-   **Backend**: Laravel (PHP)
-   **Frontend**: Blade Templates, Tailwind CSS
-   **Database**: MySQL (or compatible)

## Database Structure

The application uses the following database models and relationships:

-   **User**: Represents the application users (admins and regular users).
    -   Has many `Event` (as creator).
    -   Has many `Order`.
-   **Kategori**: Represents event categories.
    -   Has many `Event`.
-   **Event**: Represents an event.
    -   Belongs to `User` (creator).
    -   Belongs to `Kategori`.
    -   Has many `Tiket`.
    -   Has many `Order`.
-   **Tiket**: Represents a ticket type for an event.
    -   Belongs to `Event`.
    -   Has many `DetailOrder`.
    -   Belongs to many `Order` (through `detail_orders`).
-   **Order**: Represents a user's order.
    -   Belongs to `User`.
    -   Belongs to `Event`.
    -   Has many `DetailOrder`.
    -   Belongs to many `Tiket` (through `detail_orders`).
-   **DetailOrder**: Pivot table for `Order` and `Tiket`.
    -   Belongs to `Order`.
    -   Belongs to `Tiket`.

## Setup Instructions

1.  **Clone the repository:**

    ```bash
    git clone <repository-url>
    cd ticketing-app
    ```

2.  **Install dependencies:**

    ```bash
    composer install
    npm install
    ```

3.  **Environment Configuration:**

    -   Copy `.env.example` to `.env`:
        ```bash
        cp .env.example .env
        ```
    -   Update database credentials in `.env`.

4.  **Generate Application Key:**

    ```bash
    php artisan key:generate
    ```

5.  **Run Migrations:**

    ```bash
    php artisan migrate
    ```

6.  **Build Frontend Assets:**

    ```bash
    npm run build
    ```

7.  **Serve the Application:**
    ```bash
    php artisan serve
    ```

## Design & UI

The application uses a consistent design language with a primary blue color scheme defined in the Tailwind configuration. Dark mode is disabled to ensure a uniform look across all views.

## Development Guide (From Scratch)

If you want to build this application from scratch, follow these steps:

### 1. Project Setup

Create a new Laravel project and set up the database.

```bash
composer create-project laravel/laravel ticketing-app
cd ticketing-app
# Configure .env for database connection
php artisan migrate
```

### 2. Create Models and Migrations

Define the data structure by creating models and migrations.

**a. Category Model**
Used to group events.

```bash
php artisan make:model Kategori -m
```

-   **Migration**: Add `nama` column.
-   **Model**: Set `$fillable = ['nama']` and define `hasMany` relationship to `Event`.

**b. Event Model**
The main entity of the application.

```bash
php artisan make:model Event -m
```

-   **Migration**: Add `user_id`, `kategori_id`, `judul`, `deskripsi`, `tanggal_waktu`, `lokasi`, `gambar`.
-   **Model**: Set `$fillable`, define `belongsTo` relationships to `User` and `Kategori`, and `hasMany` to `Tiket` and `Order`.

**c. Ticket Model**
Represents ticket types (e.g., VIP, Regular).

```bash
php artisan make:model Tiket -m
```

-   **Migration**: Add `event_id`, `tipe`, `harga`, `stok`.
-   **Model**: Set `$fillable` and define `belongsTo` relationship to `Event`.

**d. Order and DetailOrder Models**
Handle transactions.

```bash
php artisan make:model Order -m
php artisan make:model DetailOrder -m
```

-   **Order Migration**: `user_id`, `event_id`, `total_harga`, `order_date`.
-   **DetailOrder Migration**: `order_id`, `tiket_id`, `jumlah`, `subtotal_harga`.
-   **Relationships**: Define relationships between Order, User, Event, DetailOrder, and Ticket.

### 3. Create Controllers and Routing

Implement the application logic.

**a. Admin Dashboard**

```bash
php artisan make:controller CategoryController --resource
php artisan make:controller EventController --resource
php artisan make:controller TicketController --resource
```

-   **Routes**: Create a route group with `auth` middleware.
-   **Controllers**: Implement CRUD methods (`index`, `create`, `store`, `edit`, `update`, `destroy`) using Form Requests for validation.

**b. Public Frontend**

```bash
php artisan make:controller HomeController
```

-   **HomeController**: Implement `index` (list events) and `show` (event detail).

**c. Transactions**

```bash
php artisan make:controller OrderController
```

-   **OrderController**: Handle ticket purchases (`store`) and order history.

### 4. Create Views (Blade Templates)

Build the UI using Blade and Tailwind CSS.

-   **Layouts**: `layouts/app.blade.php` (public) and `layouts/admin.blade.php` (dashboard).
-   **Components**: Navbar, Sidebar, Event Card, Table.
-   **Pages**: Home, Event Detail, Admin Management pages.

### 5. Authentication

Install Laravel Breeze or Jetstream.

```bash
composer require laravel/breeze --dev
php artisan breeze:install
```

### 6. Testing & Refinement

-   Test the flow: Register -> Login -> View Event -> Buy Ticket.
-   Ensure validations work (e.g., stock reduction).
-   Refine UI/UX.

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
