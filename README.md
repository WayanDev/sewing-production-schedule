# Sewing Production Schedule Management System

Aplikasi web untuk mengelola **jadwal produksi sewing line** pada area
produksi garment.\
Sistem ini memungkinkan admin mengatur schedule produksi berdasarkan
order, serta melakukan balancing target harian terhadap aktual output.

------------------------------------------------------------------------

## Tujuan Aplikasi

Aplikasi ini dirancang untuk membantu bagian produksi dalam:

-   Menyusun jadwal produksi untuk beberapa sewing line
-   Membagi total target produksi ke dalam target harian
-   Mencatat aktual output harian
-   Melakukan balancing otomatis jika aktual \< target
-   Menggeser schedule berikutnya jika terjadi keterlambatan (domino
    effect)
-   Memastikan tidak terjadi overlap schedule pada line yang sama

------------------------------------------------------------------------

## Skema Database

### Master Line
-   code, name, is_active

### Master Order
-   order_no, style, customer, qty_order, due_date

### Schedule
-   line_id, order_id, start_date, finish_date, qty_total_target, status

### Schedule Days
-   work_date, target_qty, actual_qty\
    Unique: (schedule_id, work_date)

------------------------------------------------------------------------

## Teknologi

-   Laravel 12
-   MySQL
-   Blade Template Engine
-   Tailwind CSS
-   Flowbite UI Components
-   Service Layer Architecture
-   Form Request Validation
-   Fetch API (AJAX)

------------------------------------------------------------------------

## Fitur Utama

-   CRUD Master Line (Modal Edit/Delete)
-   CRUD Master Order (Modal Edit/Delete)
-   Create schedule dengan target otomatis
-   Input aktual harian + balancing otomatis
-   Extend schedule + shift schedule berikutnya

------------------------------------------------------------------------

## Struktur Folder

    app/
     ┣ Http/Controllers
     ┣ Http/Requests
     ┣ Models
     ┣ Services
    resources/views/
     ┣ schedules/
     ┣ lines/
     ┗ orders/

------------------------------------------------------------------------

## Instalasi

``` bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

Akses aplikasi:

http://127.0.0.1:8000
