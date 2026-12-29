# Product Manager (Laravel)

## Setup

```bash
git clone https://github.com/sarthakgarg234/product-crud.git
cd product-crud
composer install
cp .env.example .env
php artisan key:generate
```

`.env` me apne MySQL ka database naam, user aur password daalein, phir database banayein:

```bash
mysql -u root -p -e "CREATE DATABASE product_crud CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
```

```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Login: `admin@example.com` / `password` (login ke baad password badal lein).