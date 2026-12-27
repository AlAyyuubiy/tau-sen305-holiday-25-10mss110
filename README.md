# TAU-SEN 305 Holiday Practical Assignment — Multi-User Blog & JWT API

- **Student Name:** Ayuba Adewale ASAFA
- **Matriculation Number:** 25/10mss110
- **Course:** TAU-SEN 305: Advanced Web Application Development
- **PHP Version:** 8.3.37
- **Laravel Version:** 13.x (v13.11.0 skeleton / v13.49.0 framework)
- **JWT Package:** `php-open-source-saver/jwt-auth` (v2.10.0)

## Setup Instructions

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
php artisan migrate:fresh --seed
php artisan serve
